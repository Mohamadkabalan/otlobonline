<?php

namespace Tests\Integration;

final class StorefrontTest extends IntegrationTestCase
{
    public function testHomePageBootsAndEscapesCatalogueData(): void
    {
        $response = $this->get('/beta/');
        $this->assertSame(200, $response['status']);
        $this->assertStringContainsString('Phones', $response['body']);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $response['body']);
        $this->assertStringContainsString('Phone &lt;script&gt;alert(1)&lt;/script&gt;', $response['body']);
        $this->assertStringNotContainsString('Sale <b>now</b>', $response['body']);
        $this->assertSame(200, $this->get('/')['status'], 'landing page');
    }

    public function testProductPage(): void
    {
        $response = $this->get('/beta/single-product.php?item=1');
        $this->assertSame(200, $response['status']);
        $this->assertStringContainsString('<h3>Phone &lt;script&gt;alert(1)&lt;/script&gt;</h3>', $response['body']);
        $this->assertStringContainsString('$ 180.00', $response['body'], 'discounted price');

        $this->assertSame(404, $this->get('/beta/single-product.php?item=999')['status']);
        $this->assertSame(404, $this->get('/beta/single-product.php?item=1%27%20OR%201=1')['status']);
        $this->assertSame(404, $this->get('/beta/single-product.php')['status']);
    }

    public function testCatalogueSearchIsParameterised(): void
    {
        $response = $this->get('/beta/admin/ItemsFetch.php?CategoryID=1&key=' . rawurlencode("phone') OR 1=1 -- "));
        $this->assertSame(200, $response['status']);
        $this->assertSame([], $response['json']['response']);

        $found = $this->get('/beta/admin/ItemsFetch.php?key=phone');
        $this->assertCount(1, $found['json']['response']);
        $this->assertEquals(180, $found['json']['response'][0]['NewItemPrice']);
    }

    public function testSignUpHashesPasswordAndRejectsDuplicates(): void
    {
        $token = $this->csrfFrom('/beta/login.php');
        $fields = ['_token' => $token, 'submit' => 'Create Account', 'firstName' => 'New', 'lastName' => 'Buyer',
            'email' => 'New@Example.test', 'password' => 'a-long-password', 'phone' => '70111222', 'address' => 'Achrafieh, Beirut'];
        $response = $this->post('/beta/login.php', $fields);
        $this->assertSame(302, $response['status']);

        $hash = $this->scalar("SELECT password FROM clients WHERE email = 'new@example.test'");
        $this->assertNotSame('a-long-password', $hash);
        $this->assertTrue(password_verify('a-long-password', $hash));

        $this->get('/beta/logout.php');
        $token = $this->csrfFrom('/beta/login.php');
        $again = $this->post('/beta/login.php', ['_token' => $token] + $fields);
        $this->assertSame(200, $again['status']);
        $this->assertStringContainsString('already exists', $again['body']);
        $this->assertSame('1', (string) $this->scalar("SELECT COUNT(*) FROM clients WHERE email = 'new@example.test'"));
    }

    public function testSignUpValidatesInput(): void
    {
        $token = $this->csrfFrom('/beta/login.php');
        $response = $this->post('/beta/login.php', ['_token' => $token, 'submit' => 'Create Account', 'firstName' => '<b>x</b>',
            'lastName' => 'Y', 'email' => 'not-an-email', 'password' => 'short', 'phone' => 'abc', 'address' => 'x']);
        $this->assertSame(200, $response['status']);
        $this->assertStringContainsString('valid email', $response['body']);
        $this->assertStringContainsString('at least 8 characters', $response['body']);
        $this->assertStringContainsString('value="&lt;b&gt;x&lt;/b&gt;"', $response['body'], 'sticky values are escaped');
        $this->assertSame('2', (string) $this->scalar('SELECT COUNT(*) FROM clients'));
    }

    public function testClientLoginRejectsInjectionAndIsRateLimited(): void
    {
        $token = $this->csrfFrom('/beta/login.php');
        $injection = $this->post('/beta/login.php', ['_token' => $token, 'submit' => 'Login', 'email' => self::CLIENT_EMAIL, 'password' => "' OR '1'='1"]);
        $this->assertStringContainsString('Incorrect email or password', $injection['body']);
        for ($i = 0; $i < 4; $i++) {
            $this->post('/beta/login.php', ['_token' => $token, 'submit' => 'Login', 'email' => self::CLIENT_EMAIL, 'password' => "guess $i"]);
        }
        $locked = $this->post('/beta/login.php', ['_token' => $token, 'submit' => 'Login', 'email' => self::CLIENT_EMAIL, 'password' => self::CLIENT_PASSWORD]);
        $this->assertSame(429, $locked['status']);
    }

    public function testAddToOrderRequiresLoginAndUsesTheSessionClient(): void
    {
        $anonymous = $this->post('/beta/AddToOrder.php', ['clientID' => 1, 'itemID' => 1, 'itemQunantity' => 1, 'itemColor' => 'Red']);
        $this->assertSame(403, $anonymous['status'], 'no session, no CSRF token');

        $csrf = $this->loginClient();
        $response = $this->post('/beta/AddToOrder.php', ['clientID' => 2, 'itemID' => 1, 'itemQunantity' => 2, 'itemColor' => 'Red'], $csrf);
        $this->assertSame(200, $response['status'], $response['body']);
        $this->assertTrue($response['json']['response']['status']);
        $this->assertSame('1', (string) $this->scalar('SELECT ClientID FROM orders'), 'order belongs to the logged-in client, not the posted clientID');
        $this->assertSame('0', (string) $this->scalar("SELECT COUNT(*) FROM orders WHERE ClientID = 2"));

        $this->post('/beta/AddToOrder.php', ['itemID' => 1, 'itemQunantity' => 1, 'itemColor' => 'Red'], $csrf);
        $this->assertSame('1', (string) $this->scalar('SELECT COUNT(*) FROM orders'), 'one pending order is reused');
        $this->assertSame('2', (string) $this->scalar('SELECT COUNT(*) FROM order_item'));

        foreach ([['itemQunantity' => 0], ['itemQunantity' => 500], ['itemColor' => '<img src=x onerror=alert(1)>'], ['itemID' => 999]] as $bad) {
            $rejected = $this->post('/beta/AddToOrder.php', $bad + ['itemID' => 1, 'itemQunantity' => 1, 'itemColor' => 'Red'], $csrf);
            $this->assertSame(422, $rejected['status'], json_encode($bad));
        }

        $cart = $this->post('/beta/fetchMyOrder.php');
        $this->assertStringContainsString('My Order: 2 items', $cart['body']);
        $this->assertStringContainsString('$ 540.00', $cart['body'], '3 x 180');

        $orders = $this->get('/beta/myorders.php');
        $this->assertSame(200, $orders['status']);
        $this->assertStringContainsString('$ 540.00', $orders['body']);
    }

    public function testClientsCannotRemoveItemsFromOtherClientsOrders(): void
    {
        $order = $this->insert('orders', ['status' => 'Pending', 'ClientID' => 2]);
        $this->insert('order_item', ['order_ID' => $order, 'item_ID' => 1, 'quantity' => 1, 'color' => 'Red']);
        $csrf = $this->loginClient();
        $response = $this->post('/beta/deleteItemFromOrder.php', ['orderID' => $order, 'itemID' => 1], $csrf);
        $this->assertFalse($response['json']['response']['status']);
        $this->assertSame('1', (string) $this->scalar('SELECT COUNT(*) FROM order_item'));
    }

    public function testMyOrdersRedirectsWhenLoggedOut(): void
    {
        $response = $this->get('/beta/myorders.php');
        $this->assertSame(302, $response['status']);
        $this->assertStringEndsWith('login.php', (string) $response['location']);
    }

    public function testContactFormRequiresCsrfAndValidInput(): void
    {
        $this->assertSame(403, $this->post('/beta/mail.php', ['name' => 'A', 'email' => 'a@example.test', 'message' => 'Hi'])['status']);
        $token = $this->csrfFrom('/beta/contact-us.php');
        $response = $this->post('/beta/mail.php', ['_token' => $token, 'name' => 'A', 'email' => "a@example.test\r\nBcc: victim@example.test", 'message' => 'Hi']);
        $this->assertSame(422, $response['status'], 'header injection attempt rejected');
    }

    public function testEmailCheckIsPostOnly(): void
    {
        $this->assertSame(405, $this->get('/beta/CheckAccountExisit.php?username=' . self::CLIENT_EMAIL)['status']);
        $this->assertTrue($this->post('/beta/CheckAccountExisit.php', ['username' => strtoupper(self::CLIENT_EMAIL)])['json']['response']['status']);
        $this->assertFalse($this->post('/beta/CheckAccountExisit.php', ['username' => 'nobody@example.test'])['json']['response']['status']);
    }
}
