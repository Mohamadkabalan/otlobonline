<?php
require_once __DIR__ . '/auth.php';
require_admin_api(true);

$id = input_int($_POST, 'id', 1);
if ($id === null) {
    json_status(false, ['error' => 'Invalid id'], 422);
}
$con = db();
$con->begin_transaction();
db_query('DELETE FROM order_item WHERE order_ID = ?', [$id]);
db_query('DELETE FROM orders WHERE ID = ?', [$id]);
$deleted = db_affected_rows() > 0;
$con->commit();
json_status($deleted);
