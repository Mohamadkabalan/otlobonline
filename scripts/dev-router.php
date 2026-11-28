<?php
/**
 * Router for PHP's built-in web server, for local development and tests:
 *
 *   php -S localhost:8000 scripts/dev-router.php
 *
 * The built-in server ignores .htaccess, so this applies the same deny rules,
 * and answers 404 for missing files instead of falling back to index.php.
 */
if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

$denied = preg_match('#(^|/)\.#', $path)                                       // .env, .git, .htaccess, .idea
    || preg_match('#^/(database|scripts|tests|vendor)(/|$)#', $path)           // not part of the site
    || preg_match('#(?i)(^|/)(composer\.(json|lock)|package(-lock)?\.json|bower\.json|yarn\.lock|phpunit\.xml(\.dist)?|Gruntfile\.js)$#', $path)
    || preg_match('#(?i)\.(sql|md|log)$#', $path)
    || preg_match('#(?i)^/beta/admin/images/.*\.(php\d*|phtml|phar|shtml|html?|svg|js)$#', $path);
if ($denied) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

$file = realpath($root . $path);
if ($file === false || strncmp($file, $root, strlen($root)) !== 0
    || (is_dir($file) && !is_file("$file/index.php") && !is_file("$file/index.html"))) {
    http_response_code(404);
    readfile($root . '/beta/404.html');
    return true;
}

return false; // let the built-in server serve the file
