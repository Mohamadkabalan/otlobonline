<?php
require_once __DIR__ . '/auth.php';
require_admin_api();

$response = [];
foreach (db_all('SELECT id, name, image FROM categories ORDER BY name ASC') as $row) {
    $response[] = ['CatID' => $row['id'], 'CatName' => $row['name'], 'CatImage' => $row['image']];
}
json_response(['response' => $response]);
