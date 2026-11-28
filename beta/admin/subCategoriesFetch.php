<?php
require_once __DIR__ . '/auth.php';
require_admin_api();

$catID = input_int($_REQUEST, 'CatID', 1);
$response = [];
if ($catID !== null) {
    foreach (db_all('SELECT id, name FROM subcategories WHERE category_ID = ? ORDER BY name ASC', [$catID]) as $row) {
        $response[] = ['subCatID' => $row['id'], 'subCatName' => $row['name']];
    }
}
json_response(['response' => $response]);
