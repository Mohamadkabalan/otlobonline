<?php

namespace Tests\Integration;

use mysqli;
use PHPUnit\Framework\TestCase;

/**
 * Runs requests against the real application served by a PHP-enabled web server
 * and checks the effect in the database the server uses.
 *
 * Required environment (tests are skipped when it is missing):
 *   TEST_BASE_URL   e.g. http://127.0.0.1:8000 (the repository root is the document root)
 *   TEST_DB_HOST, TEST_DB_PORT, TEST_DB_DATABASE, TEST_DB_USERNAME, TEST_DB_PASSWORD
 * The database is wiped and re-created from database/schema.sql. Never point it at real data.
 */
abstract class IntegrationTestCase extends TestCase
{
    protected const ADMIN_EMAIL = 'admin@example.test';
    protected const ADMIN_PASSWORD = 'correct horse battery staple';
    protected const CLIENT_EMAIL = 'client@example.test';
    protected const CLIENT_PASSWORD = 'client-password-1';

    protected static ?mysqli $db = null;
    private string $cookieJar = '';

    public static function setUpBeforeClass(): void
    {
        if (!getenv('TEST_BASE_URL') || !getenv('TEST_DB_DATABASE') || !function_exists('mysqli_connect')) {
            return;
        }
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        self::$db = new mysqli(
            getenv('TEST_DB_HOST') ?: '127.0.0.1',
            getenv('TEST_DB_USERNAME') ?: 'root',
            getenv('TEST_DB_PASSWORD') ?: '',
            getenv('TEST_DB_DATABASE'),
            (int) (getenv('TEST_DB_PORT') ?: 3306)
        );
        self::$db->set_charset('utf8mb4');
    }

    protected function setUp(): void
    {
        if (self::$db === null) {
            $this->markTestSkipped('Set TEST_BASE_URL and TEST_DB_* (and enable mysqli) to run integration tests.');
        }
        $this->resetDatabase();
        $this->cookieJar = tempnam(sys_get_temp_dir(), 'otlob-cookies');
    }

    protected function tearDown(): void
    {
        if ($this->cookieJar !== '' && is_file($this->cookieJar)) {
            unlink($this->cookieJar);
        }
    }

    private function resetDatabase(): void
    {
        $db = self::$db;
        $db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($db->query('SHOW TABLES')->fetch_all() as [$table]) {
            $db->query("DROP TABLE `$table`");
        }
        $db->multi_query(file_get_contents(dirname(__DIR__, 2) . '/database/schema.sql'));
        do {
            if ($result = $db->store_result()) {
                $result->free();
            }
        } while ($db->more_results() && $db->next_result());
        // schema.sql switches autocommit off for its own import; seed data must be visible to the web server.
        $db->autocommit(true);

        $this->insert('users', ['ID' => 1, 'first_name' => 'Ada', 'last_name' => 'Admin', 'email' => self::ADMIN_EMAIL,
            'password' => password_hash(self::ADMIN_PASSWORD, PASSWORD_DEFAULT), 'role' => 1]);
        $this->insert('clients', ['id' => 1, 'first_name' => 'Cleo', 'last_name' => 'Client', 'email' => self::CLIENT_EMAIL,
            'phone' => '70123456', 'address' => 'Hamra Street, Beirut', 'password' => password_hash(self::CLIENT_PASSWORD, PASSWORD_DEFAULT)]);
        $this->insert('clients', ['id' => 2, 'first_name' => 'Other', 'last_name' => 'Person', 'email' => 'other@example.test',
            'phone' => '70999999', 'address' => 'Verdun, Beirut', 'password' => password_hash('other-password', PASSWORD_DEFAULT)]);
        $this->insert('categories', ['id' => 1, 'name' => 'Phones', 'image' => 'images/categories/phones.jpg']);
        $this->insert('subcategories', ['id' => 1, 'name' => 'Android', 'category_ID' => 1]);
        $this->insert('brands', ['id' => 1, 'brand' => 'Acme', 'image' => 'images/brands/acme.png']);
        $this->insert('colors', ['id' => 1, 'color' => 'Red']);
        $this->insert('items', ['id' => 1, 'name' => 'Phone <script>alert(1)</script>', 'price' => 200, 'discount' => 10,
            'text' => 'A "great" phone', 'OutOfStock' => 0, 'category_ID' => 1, 'subCategory_ID' => 1, 'NewArrival' => 1,
            'NewArrivalStopDate' => '2099-01-01', 'discountStopDate' => '2099-01-01', 'brandID' => 1]);
        $this->insert('itemimages', ['id' => 1, 'link' => 'images/items/1.jpg', 'itemID' => 1, 'main' => 1]);
        $this->insert('itemscolor', ['color' => 'Red', 'itemID' => 1]);
        $this->insert('banners', ['id' => 1, 'Title' => 'Sale <b>now</b>', 'Description' => 'Everything', 'Image' => 'images/slider/1.jpg']);
    }

    protected function insert(string $table, array $row): int
    {
        $columns = implode(', ', array_map(static fn($c) => "`$c`", array_keys($row)));
        $marks = implode(', ', array_fill(0, count($row), '?'));
        $stmt = self::$db->prepare("INSERT INTO `$table` ($columns) VALUES ($marks)");
        $stmt->bind_param(str_repeat('s', count($row)), ...array_map('strval', array_values($row)));
        $stmt->execute();
        return self::$db->insert_id;
    }

    protected function scalar(string $sql): mixed
    {
        $row = self::$db->query($sql)->fetch_row();
        return $row[0] ?? null;
    }

    /**
     * @param array<string, mixed> $fields  POST fields; a CURLFile value uploads a file
     * @return array{status: int, body: string, location: ?string, json: mixed}
     */
    protected function request(string $method, string $path, array $fields = [], array $headers = []): array
    {
        $ch = curl_init(rtrim(getenv('TEST_BASE_URL'), '/') . $path);
        $hasFile = (bool) array_filter($fields, static fn($v) => $v instanceof \CURLFile);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_COOKIEJAR => $this->cookieJar,
            CURLOPT_COOKIEFILE => $this->cookieJar,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $hasFile ? $fields : http_build_query($fields));
        }
        $raw = curl_exec($ch);
        $this->assertIsString($raw, 'request failed: ' . curl_error($ch));
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $location = curl_getinfo($ch, CURLINFO_REDIRECT_URL) ?: null;
        $body = substr($raw, $headerSize);
        return ['status' => $status, 'body' => $body, 'location' => $location, 'json' => json_decode($body, true)];
    }

    protected function get(string $path): array
    {
        return $this->request('GET', $path);
    }

    protected function post(string $path, array $fields = [], ?string $csrf = null): array
    {
        return $this->request('POST', $path, $fields, $csrf === null ? [] : ['X-CSRF-Token: ' . $csrf]);
    }

    /** Read the CSRF token a page embeds for its AJAX calls or forms. */
    protected function csrfFrom(string $path): string
    {
        $body = $this->get($path)['body'];
        if (preg_match('/APP_CSRF_TOKEN = "([a-f0-9]{64})"/', $body, $m) || preg_match('/name="_token" value="([a-f0-9]{64})"/', $body, $m)) {
            return $m[1];
        }
        $this->fail("No CSRF token found on $path");
    }

    protected function loginAdmin(): string
    {
        $token = $this->csrfFrom('/beta/admin/login.php');
        $response = $this->post('/beta/admin/login.php', ['_token' => $token, 'email' => self::ADMIN_EMAIL, 'password' => self::ADMIN_PASSWORD]);
        $this->assertSame(302, $response['status'], 'admin login');
        $this->assertStringEndsWith('Categories.php', (string) $response['location']);
        return $this->csrfFrom('/beta/admin/Categories.php');
    }

    protected function loginClient(string $email = self::CLIENT_EMAIL, string $password = self::CLIENT_PASSWORD): string
    {
        $token = $this->csrfFrom('/beta/login.php');
        $response = $this->post('/beta/login.php', ['_token' => $token, 'submit' => 'Login', 'email' => $email, 'password' => $password]);
        $this->assertSame(302, $response['status'], 'client login');
        return $this->csrfFrom('/beta/index.php');
    }
}
