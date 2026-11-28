<?php
/**
 * Application bootstrap shared by the storefront and the admin panel.
 *
 * Loads settings from .env, configures error handling and the session, and
 * provides the database connection plus small helpers for output escaping,
 * CSRF protection, JSON responses, input validation, rate limiting and
 * image uploads. Include it with require_once before any output.
 */

require_once __DIR__ . '/env.php';

const UPLOAD_BASE_DIR = __DIR__ . '/admin';
const UPLOAD_MAX_BYTES = 5 * 1024 * 1024;

/** Upload targets, relative to UPLOAD_BASE_DIR. The browser never chooses the path. */
const UPLOAD_DIRS = [
    'categories' => 'images/categories/',
    'brands' => 'images/brands/',
    'slider' => 'images/slider/',
    'items' => 'images/items/',
];

function app_debug(): bool
{
    return filter_var(env_value('APP_DEBUG', '0'), FILTER_VALIDATE_BOOLEAN);
}

if (PHP_SAPI !== 'cli') {
    ini_set('display_errors', app_debug() ? '1' : '0');
    error_reporting(E_ALL);
    set_exception_handler(static function (Throwable $e): void {
        error_log((string) $e);
        if (!headers_sent()) {
            http_response_code(500);
        }
        echo app_debug() ? '<pre>' . e((string) $e) . '</pre>' : 'Something went wrong. Please try again later.';
    });
}

/** Escape a value for HTML text or a quoted attribute. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function db(): mysqli
{
    static $con = null;
    if ($con === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $con = new mysqli(
            env_value('DB_HOST', 'localhost'),
            env_value('DB_USERNAME', ''),
            env_value('DB_PASSWORD', ''),
            env_value('DB_DATABASE', 'otlobOnline'),
            (int) env_value('DB_PORT', '3306')
        );
        $con->set_charset('utf8mb4');
    }
    return $con;
}

/** Run a prepared statement and return the result set (SELECT) or null for writes. */
function db_query(string $sql, array $params = []): ?mysqli_result
{
    $stmt = db()->prepare($sql);
    if ($params) {
        $stmt->bind_param(str_repeat('s', count($params)), ...array_map(
            static fn($p) => $p === null ? null : (string) $p,
            array_values($params)
        ));
    }
    $stmt->execute();
    db_affected_rows($stmt->affected_rows);
    if ($stmt->field_count === 0) {
        return null;
    }
    $result = $stmt->get_result();
    return $result === false ? null : $result;
}

/** Rows changed by the last db_query() write (the connection's own counter is reset by get_result()). */
function db_affected_rows(?int $set = null): int
{
    static $affected = 0;
    if ($set !== null) {
        $affected = $set;
    }
    return $affected;
}

/** @return array<int, array<string, mixed>> */
function db_all(string $sql, array $params = []): array
{
    $result = db_query($sql, $params);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function db_one(string $sql, array $params = []): ?array
{
    $result = db_query($sql, $params);
    $row = $result ? $result->fetch_assoc() : null;
    return $row ?: null;
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    if (PHP_SAPI === 'cli') {
        // Command-line scripts and unit tests have no cookies; use an in-memory session.
        $_SESSION = $_SESSION ?? [];
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Call right after a successful login to prevent session fixation. */
function login_session(array $values): void
{
    start_session();
    session_regenerate_id(true);
    foreach ($values as $key => $value) {
        $_SESSION[$key] = $value;
    }
}

function logout_session(): void
{
    start_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $p['path'],
            'domain' => $p['domain'],
            'secure' => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'] ?: 'Lax',
        ]);
    }
    session_destroy();
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    $sent = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($sent) && $sent !== '' && hash_equals(csrf_token(), $sent);
}

/**
 * Inline script for pages that make AJAX calls: defines escapeHtml() for
 * client-side rendering and sends the CSRF token with every jQuery request.
 */
function csrf_script(): string
{
    $token = json_encode(csrf_token());
    return <<<HTML
<script>
window.escapeHtml = function (value) {
    return String(value === null || value === undefined ? '' : value).replace(/[&<>"'`]/g, function (c) {
        return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '`': '&#96;'}[c];
    });
};
window.APP_CSRF_TOKEN = {$token};
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery) {
        window.jQuery.ajaxSetup({headers: {'X-CSRF-Token': window.APP_CSRF_TOKEN}});
    }
});
</script>
HTML;
}

function json_response(array $data, int $status = 200): void
{
    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
    exit;
}

/** Standard JSON reply used by the existing front-end code: {"response": {...}}. */
function json_status(bool $ok, array $extra = [], int $status = 200): void
{
    json_response(['response' => ['status' => $ok] + $extra], $status);
}

function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        header('Allow: POST');
        json_status(false, ['error' => 'Method not allowed'], 405);
    }
}

/** For state-changing endpoints: POST only, with a valid CSRF token. */
function require_post_with_csrf(): void
{
    require_post();
    if (!csrf_valid()) {
        json_status(false, ['error' => 'Invalid or missing CSRF token'], 403);
    }
}

function not_found(): void
{
    http_response_code(404);
    readfile(__DIR__ . '/404.html');
    exit;
}

function input_int(array $source, string $key, ?int $min = null, ?int $max = null): ?int
{
    $options = [];
    if ($min !== null) {
        $options['min_range'] = $min;
    }
    if ($max !== null) {
        $options['max_range'] = $max;
    }
    $value = filter_var($source[$key] ?? null, FILTER_VALIDATE_INT, ['options' => $options]);
    return $value === false ? null : $value;
}

function input_str(array $source, string $key, int $maxLength = 255): string
{
    $value = $source[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = trim($value);
    return function_exists('mb_substr') ? mb_substr($value, 0, $maxLength) : substr($value, 0, $maxLength);
}

function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? 'cli');
}

/**
 * Fixed-window rate limiter backed by the `rate_limits` table.
 * Returns true while the caller is within $max hits per $windowSeconds.
 */
function rate_limit(string $bucket, int $max, int $windowSeconds): bool
{
    $key = hash('sha256', $bucket);
    $now = time();
    $cutoff = $now - $windowSeconds;
    db_query(
        'INSERT INTO rate_limits (bucket, hits, window_start) VALUES (?, 1, ?)
         ON DUPLICATE KEY UPDATE
             hits = IF(window_start <= ?, 1, hits + 1),
             window_start = IF(window_start <= ?, ?, window_start)',
        [$key, $now, $cutoff, $cutoff, $now]
    );
    $row = db_one('SELECT hits FROM rate_limits WHERE bucket = ?', [$key]);
    return $row !== null && (int) $row['hits'] <= $max;
}

function rate_limit_clear(string $bucket): void
{
    db_query('DELETE FROM rate_limits WHERE bucket = ?', [hash('sha256', $bucket)]);
}

/**
 * Check that a file on disk is a real JPEG/PNG/GIF/WebP image.
 * Returns the extension to store it under, or null if it is not an allowed image.
 */
function detect_image_extension(string $path): ?string
{
    $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    $info = @getimagesize($path);
    if ($info === false || !isset($allowed[$info[2]])) {
        return null;
    }
    return $allowed[$info[2]];
}

/**
 * Validate and store an uploaded image under one of UPLOAD_DIRS.
 * The file gets a random name and an extension derived from its real type.
 * Returns the stored path relative to the admin folder, or null on failure.
 */
function store_uploaded_image(string $field, string $target): ?string
{
    if (!isset(UPLOAD_DIRS[$target])) {
        throw new InvalidArgumentException("Unknown upload target: $target");
    }
    $file = $_FILES[$field] ?? null;
    if (!is_array($file) || !is_string($file['tmp_name'] ?? null)
        || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
        || $file['size'] > UPLOAD_MAX_BYTES
        || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }
    $extension = detect_image_extension($file['tmp_name']);
    if ($extension === null) {
        return null;
    }
    $relative = UPLOAD_DIRS[$target] . bin2hex(random_bytes(16)) . '.' . $extension;
    $absolute = UPLOAD_BASE_DIR . '/' . $relative;
    if (!is_dir(dirname($absolute))) {
        mkdir(dirname($absolute), 0755, true);
    }
    return move_uploaded_file($file['tmp_name'], $absolute) ? $relative : null;
}

function current_client_id(): ?int
{
    start_session();
    $id = $_SESSION['userID'] ?? null;
    return is_numeric($id) && (int) $id > 0 ? (int) $id : null;
}

/** Final unit price after an active percentage discount. */
function discounted_price(float $price, int $discount, ?string $discountStopDate, ?string $today = null): float
{
    $today = $today ?? date('Y-m-d');
    if ($discount <= 0 || ($discountStopDate !== null && $discountStopDate !== '' && $today > $discountStopDate)) {
        return $price;
    }
    return round($price - ($price * min($discount, 100) / 100), 2);
}

/**
 * The client's open ("Pending") order with its lines and subtotal.
 * @return array{orderID: ?int, lines: array<int, array<string, mixed>>, subtotal: float}
 */
function client_pending_order(int $clientID): array
{
    $order = db_one("SELECT ID FROM orders WHERE ClientID = ? AND status = 'Pending' ORDER BY ID LIMIT 1", [$clientID]);
    if (!$order) {
        return ['orderID' => null, 'lines' => [], 'subtotal' => 0.0];
    }
    $rows = db_all(
        'SELECT items.id, items.name, items.price, items.discount, items.discountStopDate,
                order_item.quantity, order_item.color,
                (SELECT link FROM itemimages WHERE itemimages.itemID = items.id AND itemimages.main = 1 LIMIT 1) AS link
         FROM order_item
         INNER JOIN items ON order_item.item_ID = items.id
         WHERE order_item.order_ID = ?
         ORDER BY order_item.orderItemID',
        [$order['ID']]
    );
    $lines = [];
    $subtotal = 0.0;
    foreach ($rows as $row) {
        $unit = discounted_price((float) $row['price'], (int) $row['discount'], $row['discountStopDate']);
        $total = round($unit * (int) $row['quantity'], 2);
        $subtotal += $total;
        $lines[] = $row + ['unit_price' => $unit, 'line_total' => $total];
    }
    return ['orderID' => (int) $order['ID'], 'lines' => $lines, 'subtotal' => round($subtotal, 2)];
}

/** @return array<int, string> item id => comma-separated colours, loaded in one query */
function item_colors_map(): array
{
    $map = [];
    foreach (db_all('SELECT itemID, color FROM itemscolor ORDER BY id') as $row) {
        $map[(int) $row['itemID']][] = $row['color'];
    }
    return array_map(static fn(array $colors) => implode(',', $colors), $map);
}

/**
 * Escaped, display-ready values for one product card in the storefront templates.
 * @return array<string, mixed>
 */
function product_card(array $row, array $colorsByItem): array
{
    $price = (float) $row['price'];
    $final = discounted_price($price, (int) $row['discount'], $row['discountStopDate'] ?? null);
    $id = (int) $row['id'];
    return [
        'itemID' => $id,
        'itemName' => e($row['name']),
        'originItemPrice' => money($price),
        'NewItemPrice' => money($final),
        'itemDiscount' => $final < $price ? (int) $row['discount'] : 0,
        'itemDesc' => e($row['text']),
        'itemImage' => e($row['link']),
        'discountStopDate' => e($row['discountStopDate'] ?? ''),
        'colors' => e($colorsByItem[$id] ?? ''),
    ];
}

function money($amount): string
{
    return number_format((float) $amount, 2);
}

if (PHP_SAPI !== 'cli') {
    start_session();
}
