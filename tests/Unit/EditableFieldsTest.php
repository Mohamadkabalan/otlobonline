<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class EditableFieldsTest extends TestCase
{
    public function testAllowsKnownFieldsWithCanonicalNames(): void
    {
        $this->assertSame(['categories', 'name', 'text'], editable_field('categories', 'Name'));
        $this->assertSame(['items', 'price', 'price'], editable_field('ITEMS', 'price'));
        $this->assertSame(['orders', 'status', 'order_status'], editable_field('orders', 'status'));
    }

    /** @return array<string, array{string, string}> */
    public static function forbiddenFields(): array
    {
        return [
            'admin passwords' => ['users', 'password'],
            'client passwords' => ['clients', 'password'],
            'client email' => ['clients', 'email'],
            'unknown table' => ['rate_limits', 'hits'],
            'injection in table' => ['items` SET name=1 -- ', 'name'],
            'injection in column' => ['items', 'name` = 1, `price'],
            'primary keys' => ['items', 'id'],
        ];
    }

    #[DataProvider('forbiddenFields')]
    public function testRejectsEverythingElse(string $table, string $column): void
    {
        $this->assertNull(editable_field($table, $column));
    }

    /** @return array<string, array{string, string, bool, ?string}> */
    public static function values(): array
    {
        return [
            'text ok' => ['text', ' Phones ', true, 'Phones'],
            'text empty' => ['text', '  ', false, null],
            'price ok' => ['price', '19.5', true, '19.5'],
            'price negative' => ['price', '-1', false, null],
            'price text' => ['price', '1; DROP TABLE items', false, null],
            'percent ok' => ['percent', '15', true, '15'],
            'percent high' => ['percent', '101', false, null],
            'flag ok' => ['flag', '1', true, '1'],
            'flag bad' => ['flag', 'yes', false, null],
            'date ok' => ['date', '2026-02-28', true, '2026-02-28'],
            'date invalid' => ['date', '2026-02-30', false, null],
            'status ok' => ['order_status', 'Delivered', true, 'Delivered'],
            'status bad' => ['order_status', 'Refunded', false, null],
            'id ok' => ['id', '3', true, '3'],
            'id zero' => ['id', '0', false, null],
        ];
    }

    #[DataProvider('values')]
    public function testValidatesValues(string $rule, string $input, bool $ok, ?string $expected): void
    {
        [$valid, $value] = normalise_field_value($rule, $input);
        $this->assertSame($ok, $valid);
        if ($ok) {
            $this->assertSame($expected, $value);
        }
    }

    public function testNowRuleIgnoresInputAndReturnsTimestamp(): void
    {
        [$ok, $value] = normalise_field_value('now', 'anything');
        $this->assertTrue($ok);
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $value);
    }
}
