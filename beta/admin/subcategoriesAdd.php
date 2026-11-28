<?php
require_once __DIR__ . '/auth.php';
require_admin_api(true);

$name = input_str($_POST, 'SubCategoryName', 255);
$catID = input_int($_POST, 'catID', 1);
if ($name === '' || $catID === null) {
    json_status(false, ['error' => 'Name and category are required'], 422);
}
db_query('INSERT INTO subcategories (name, category_ID) VALUES (?, ?)', [$name, $catID]);
json_status(db_affected_rows() > 0);
