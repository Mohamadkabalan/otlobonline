<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/editable_fields.php';
require_admin_api(true);

$id = input_int($_POST, 'id', 1);
$field = editable_field(input_str($_POST, 'table', 64), input_str($_POST, 'column_name', 64));
if ($id === null || $field === null) {
    json_status(false, ['error' => 'This field cannot be edited'], 422);
}
[$table, $column, $rule] = $field;

[$ok, $value] = normalise_field_value($rule, is_string($_POST['text'] ?? null) ? $_POST['text'] : '');
if (!$ok) {
    json_status(false, ['error' => $value], 422);
}

// $table and $column come from the EDITABLE_FIELDS allow-list, never from the request.
$idColumn = $table === 'orders' ? 'ID' : 'id';
db_query("UPDATE `$table` SET `$column` = ? WHERE `$idColumn` = ?", [$value, $id]);
json_status(db_affected_rows() > 0);
