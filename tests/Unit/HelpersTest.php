<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class HelpersTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        $_POST = [];
        unset($_SERVER['HTTP_X_CSRF_TOKEN']);
    }

    public function testEscapesHtmlSpecialCharacters(): void
    {
        $this->assertSame('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt; &#039;a&#039; &amp;', e('<script>alert("x")</script> \'a\' &'));
        $this->assertSame('', e(null));
        $this->assertSame('42', e(42));
    }

    public function testCsrfTokenIsStableAndValidated(): void
    {
        $token = csrf_token();
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $token);
        $this->assertSame($token, csrf_token());
        $this->assertFalse(csrf_valid(), 'missing token');

        $_POST['_token'] = 'wrong';
        $this->assertFalse(csrf_valid(), 'wrong token');

        $_POST['_token'] = $token;
        $this->assertTrue(csrf_valid(), 'form field');

        $_POST = [];
        $_SERVER['HTTP_X_CSRF_TOKEN'] = $token;
        $this->assertTrue(csrf_valid(), 'AJAX header');
        $this->assertStringContainsString('value="' . $token . '"', csrf_field());
    }

    public function testInputHelpersValidateAndTrim(): void
    {
        $data = ['id' => '12', 'neg' => '-1', 'text' => 'abc', 'arr' => ['x'], 'name' => "  Ann  "];
        $this->assertSame(12, input_int($data, 'id', 1));
        $this->assertNull(input_int($data, 'neg', 1));
        $this->assertNull(input_int($data, 'text'));
        $this->assertNull(input_int($data, 'missing'));
        $this->assertSame(5, input_int(['q' => '5'], 'q', 1, 99));
        $this->assertNull(input_int(['q' => '100'], 'q', 1, 99));
        $this->assertSame('Ann', input_str($data, 'name'));
        $this->assertSame('', input_str($data, 'arr'), 'arrays are not strings');
        $this->assertSame('ab', input_str(['s' => 'abcdef'], 's', 2));
    }

    public function testDiscountedPrice(): void
    {
        $this->assertSame(90.0, discounted_price(100.0, 10, '2030-01-01', '2026-01-01'));
        $this->assertSame(90.0, discounted_price(100.0, 10, '2026-01-01', '2026-01-01'), 'last day still discounted');
        $this->assertSame(100.0, discounted_price(100.0, 10, '2025-12-31', '2026-01-01'), 'expired');
        $this->assertSame(100.0, discounted_price(100.0, 0, '2030-01-01', '2026-01-01'));
        $this->assertSame(0.0, discounted_price(100.0, 150, '2030-01-01', '2026-01-01'), 'capped at 100%');
    }

    public function testRecognisesRealImagesOnly(): void
    {
        $dir = sys_get_temp_dir() . '/otlob-test-' . bin2hex(random_bytes(4));
        mkdir($dir);
        try {
            $png = "$dir/a.png";
            file_put_contents($png, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));
            $this->assertSame('png', detect_image_extension($png));

            $php = "$dir/shell.php";
            file_put_contents($php, '<?php system($_GET["c"]);');
            $this->assertNull(detect_image_extension($php));

            $svg = "$dir/x.svg";
            file_put_contents($svg, '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>');
            $this->assertNull(detect_image_extension($svg), 'SVG can carry script');

            // A GIF header followed by PHP is stored as .gif, never with a script extension.
            $polyglot = "$dir/poly.php";
            file_put_contents($polyglot, "GIF89a\x01\x00\x01\x00\x00\x00\x00;<?php echo 1;");
            $this->assertSame('gif', detect_image_extension($polyglot));
        } finally {
            array_map('unlink', glob("$dir/*"));
            rmdir($dir);
        }
    }

    public function testUploadTargetsAreFixedDirectories(): void
    {
        foreach (UPLOAD_DIRS as $dir) {
            $this->assertMatchesRegularExpression('#^images/[a-z]+/$#', $dir);
        }
        $this->expectException(\InvalidArgumentException::class);
        store_uploaded_image('file', '../../');
    }
}
