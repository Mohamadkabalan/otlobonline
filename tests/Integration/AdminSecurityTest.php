<?php

namespace Tests\Integration;

use PHPUnit\Framework\Attributes\DataProvider;

final class AdminSecurityTest extends IntegrationTestCase
{
    /** @return array<string, array{string}> */
    public static function adminEndpoints(): array
    {
        $names = ['update_data', 'upload', 'uploadItemImages', 'ItemAdd', 'ItemsDelete', 'Category_delete', 'SubCategory_delete',
            'brand_delete', 'banners_delete', 'banners_insert', 'brandsAdd', 'categoriesAdd', 'subcategoriesAdd', 'orderDelete',
            'updateItemColor', 'clientsFetch', 'OrdersFetch', 'CategoriesFetch', 'brandsFetch', 'subCategoriesFetch', 'banners_display'];
        return array_combine($names, array_map(static fn($n) => ["/beta/admin/$n.php"], $names));
    }

    #[DataProvider('adminEndpoints')]
    public function testEndpointsRejectAnonymousCallers(string $path): void
    {
        $response = $this->post($path, ['id' => 1, 'table' => 'users', 'column_name' => 'password', 'text' => 'x']);
        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['json']['response']['status']);
    }

    /** @return array<string, array{string}> */
    public static function adminPages(): array
    {
        $pages = ['Categories', 'subcategories', 'brands', 'Items', 'orders', 'clients', 'banners'];
        return array_combine($pages, array_map(static fn($p) => ["/beta/admin/$p.php"], $pages));
    }

    #[DataProvider('adminPages')]
    public function testPagesRedirectAnonymousVisitorsWithoutLeakingContent(string $path): void
    {
        $response = $this->get($path);
        $this->assertSame(302, $response['status']);
        $this->assertStringEndsWith('login.php', (string) $response['location']);
        $this->assertSame('', trim($response['body']), 'no page content after the redirect');
    }

    public function testRemovedMaintenancePagesAreGone(): void
    {
        foreach (['waiters.php', 'backup/Items.php', 'ItemUpdate.php', 'index2.php', 'home.php', 'pages/examples/login.html'] as $page) {
            $this->assertSame(404, $this->get("/beta/admin/$page")['status'], $page);
        }
        $index = $this->get('/beta/admin/');
        $this->assertSame(302, $index['status']);
        $this->assertSame('', trim($index['body']));
    }

    public function testLoginRejectsSqlInjectionAndWrongPasswords(): void
    {
        $token = $this->csrfFrom('/beta/admin/login.php');
        foreach (["x' OR '1'='1", 'wrong password'] as $password) {
            $response = $this->post('/beta/admin/login.php', ['_token' => $token, 'email' => self::ADMIN_EMAIL, 'password' => $password]);
            $this->assertSame(200, $response['status']);
            $this->assertStringContainsString('Incorrect email or password', $response['body']);
        }
        $this->assertSame(302, $this->get('/beta/admin/Categories.php')['status'], 'still logged out');
    }

    public function testLoginRequiresCsrfToken(): void
    {
        $this->get('/beta/admin/login.php');
        $response = $this->post('/beta/admin/login.php', ['email' => self::ADMIN_EMAIL, 'password' => self::ADMIN_PASSWORD]);
        $this->assertStringContainsString('session expired', $response['body']);
        $this->assertSame(302, $this->get('/beta/admin/Categories.php')['status']);
    }

    public function testLoginIsRateLimited(): void
    {
        $token = $this->csrfFrom('/beta/admin/login.php');
        for ($i = 0; $i < 5; $i++) {
            $this->post('/beta/admin/login.php', ['_token' => $token, 'email' => self::ADMIN_EMAIL, 'password' => "guess $i"]);
        }
        $response = $this->post('/beta/admin/login.php', ['_token' => $token, 'email' => self::ADMIN_EMAIL, 'password' => self::ADMIN_PASSWORD]);
        $this->assertSame(429, $response['status']);
        $this->assertSame(302, $this->get('/beta/admin/Categories.php')['status'], 'even the right password is refused while locked');
    }

    public function testAdminCanLogInAndSeeEscapedData(): void
    {
        $this->loginAdmin();
        $page = $this->get('/beta/admin/Categories.php');
        $this->assertSame(200, $page['status']);
        $this->assertStringContainsString('Ada Admin', $page['body']);

        $banners = $this->get('/beta/admin/banners_display.php');
        $this->assertStringContainsString('Sale &lt;b&gt;now&lt;/b&gt;', $banners['body']);
    }

    public function testMutationsRequireCsrfToken(): void
    {
        $this->loginAdmin();
        $response = $this->post('/beta/admin/Category_delete.php', ['id' => 1]);
        $this->assertSame(403, $response['status']);
        $this->assertSame('1', (string) $this->scalar('SELECT COUNT(*) FROM categories'));
    }

    public function testMutationsRejectGet(): void
    {
        $this->loginAdmin();
        $this->assertSame(405, $this->get('/beta/admin/Category_delete.php?id=1')['status']);
    }

    public function testInlineEditOnlyTouchesAllowListedFields(): void
    {
        $csrf = $this->loginAdmin();
        $hash = $this->scalar('SELECT password FROM users WHERE ID = 1');

        $denied = $this->post('/beta/admin/update_data.php', ['id' => 1, 'table' => 'users', 'column_name' => 'password', 'text' => 'pwned'], $csrf);
        $this->assertSame(422, $denied['status']);
        $this->assertSame($hash, $this->scalar('SELECT password FROM users WHERE ID = 1'));

        $invalid = $this->post('/beta/admin/update_data.php', ['id' => 1, 'table' => 'items', 'column_name' => 'discount', 'text' => '250'], $csrf);
        $this->assertSame(422, $invalid['status']);

        $ok = $this->post('/beta/admin/update_data.php', ['id' => 1, 'table' => 'items', 'column_name' => 'price', 'text' => '150.5'], $csrf);
        $this->assertTrue($ok['json']['response']['status']);
        $this->assertSame('150.5', (string) $this->scalar('SELECT price FROM items WHERE id = 1'));
    }

    public function testUploadsAcceptImagesOnlyAndIgnoreClientPaths(): void
    {
        $csrf = $this->loginAdmin();
        $dir = dirname(__DIR__, 2) . '/beta/admin/images/categories';
        $before = glob("$dir/*");

        $shell = tempnam(sys_get_temp_dir(), 'shell');
        file_put_contents($shell, '<?php echo "owned";');
        $rejected = $this->request('POST', '/beta/admin/upload.php', [
            'id' => 1, 'table' => 'categories', 'path' => '../../', 'columnName' => 'image',
            'file' => new \CURLFile($shell, 'application/x-php', 'shell.php'),
        ], ['X-CSRF-Token: ' . $csrf]);
        unlink($shell);
        $this->assertSame(422, $rejected['status']);
        $this->assertSame($before, glob("$dir/*"), 'nothing was written');

        $accepted = $this->request('POST', '/beta/admin/upload.php', [
            'id' => 1, 'table' => 'categories', 'path' => '../../', 'columnName' => 'image',
            'file' => new \CURLFile(dirname(__DIR__) . '/fixtures/pixel.png', 'image/png', 'evil.php'),
        ], ['X-CSRF-Token: ' . $csrf]);
        $this->assertTrue($accepted['json']['response']['status']);
        $stored = $accepted['json']['response']['ImagePath'];
        $this->assertMatchesRegularExpression('#^images/categories/[a-f0-9]{32}\.png$#', $stored);
        $this->assertSame($stored, $this->scalar('SELECT image FROM categories WHERE id = 1'));
        $this->assertFileExists(dirname(__DIR__, 2) . '/beta/admin/' . $stored);
        unlink(dirname(__DIR__, 2) . '/beta/admin/' . $stored);

        $badTable = $this->request('POST', '/beta/admin/upload.php', [
            'id' => 1, 'table' => 'users', 'file' => new \CURLFile(dirname(__DIR__) . '/fixtures/pixel.png', 'image/png', 'a.png'),
        ], ['X-CSRF-Token: ' . $csrf]);
        $this->assertSame(422, $badTable['status']);
    }

    public function testOrderDeleteRemovesOrderAndItsLines(): void
    {
        $csrf = $this->loginAdmin();
        $order = $this->insert('orders', ['status' => 'Pending', 'ClientID' => 1]);
        $this->insert('order_item', ['order_ID' => $order, 'item_ID' => 1, 'quantity' => 1, 'color' => 'Red']);
        $response = $this->post('/beta/admin/orderDelete.php', ['id' => $order], $csrf);
        $this->assertTrue($response['json']['response']['status']);
        $this->assertSame('0', (string) $this->scalar('SELECT COUNT(*) FROM order_item'));
    }

    public function testClientListDoesNotExposePasswords(): void
    {
        $this->loginAdmin();
        $response = $this->get('/beta/admin/clientsFetch.php');
        $this->assertCount(2, $response['json']['response']);
        $this->assertStringNotContainsString('$2y$', $response['body']);
    }
}
