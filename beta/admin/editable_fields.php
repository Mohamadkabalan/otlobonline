<?php
/**
 * Columns the admin panel may edit inline through update_data.php, with the
 * validation rule for each. Anything not listed here is rejected.
 */
const EDITABLE_FIELDS = [
    'categories' => ['name' => 'text'],
    'subcategories' => ['name' => 'text'],
    'brands' => ['brand' => 'text'],
    'banners' => ['Title' => 'text', 'Description' => 'longtext'],
    'clients' => ['address' => 'longtext'],
    'orders' => ['status' => 'order_status', 'DeliveryDate' => 'now'],
    'items' => [
        'name' => 'text',
        'text' => 'longtext',
        'price' => 'price',
        'discount' => 'percent',
        'OutOfStock' => 'flag',
        'NewArrival' => 'flag',
        'discountStopDate' => 'date',
        'NewArrivalStopDate' => 'date',
        'brandID' => 'id',
    ],
];

const ORDER_STATUSES = ['Pending', 'Processing', 'Delivered'];

/**
 * Resolve a table/column pair sent by the browser to its canonical spelling.
 * Returns [table, column, rule] or null when the pair is not editable.
 */
function editable_field(string $table, string $column): ?array
{
    foreach (EDITABLE_FIELDS as $t => $columns) {
        if (strcasecmp($t, $table) !== 0) {
            continue;
        }
        foreach ($columns as $c => $rule) {
            if (strcasecmp($c, $column) === 0) {
                return [$t, $c, $rule];
            }
        }
    }
    return null;
}

/**
 * Validate and normalise a value for the given rule.
 * Returns [true, value] on success or [false, error message].
 */
function normalise_field_value(string $rule, string $value): array
{
    $value = trim($value);
    switch ($rule) {
        case 'text':
            return $value === '' || mb_strlen($value) > 255 ? [false, 'Enter between 1 and 255 characters'] : [true, $value];
        case 'longtext':
            return mb_strlen($value) > 5000 ? [false, 'Text is too long'] : [true, $value];
        case 'price':
            return is_numeric($value) && (float) $value >= 0 ? [true, (string) (float) $value] : [false, 'Enter a valid price'];
        case 'percent':
            $int = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100]]);
            return $int === false ? [false, 'Enter a whole number from 0 to 100'] : [true, (string) $int];
        case 'flag':
            return in_array($value, ['0', '1'], true) ? [true, $value] : [false, 'Expected 0 or 1'];
        case 'id':
            $int = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            return $int === false ? [false, 'Invalid id'] : [true, (string) $int];
        case 'date':
            $date = DateTime::createFromFormat('!Y-m-d', $value);
            return $date && $date->format('Y-m-d') === $value ? [true, $value] : [false, 'Enter a date as YYYY-MM-DD'];
        case 'order_status':
            return in_array($value, ORDER_STATUSES, true) ? [true, $value] : [false, 'Unknown order status'];
        case 'now':
            return [true, date('Y-m-d H:i:s')];
    }
    return [false, 'Unsupported field'];
}
