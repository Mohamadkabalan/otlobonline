<?php
require_once __DIR__ . '/auth.php';
require_admin_api(true);

$itemID = input_int($_POST, 'itemID', 1);
if ($itemID === null) {
    json_status(false, ['error' => 'Invalid item'], 422);
}
$colors = array_unique(array_filter(array_map('trim', explode(',', input_str($_POST, 'colors', 2000))), 'strlen'));

$con = db();
$con->begin_transaction();
db_query('DELETE FROM itemscolor WHERE itemID = ?', [$itemID]);
foreach ($colors as $color) {
    db_query('INSERT INTO itemscolor (color, itemID) VALUES (?, ?)', [mb_substr($color, 0, 50), $itemID]);
}
$con->commit();
json_status(true);
