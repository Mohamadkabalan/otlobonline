<?php
require_once __DIR__ . '/auth.php';
require_admin_api();

$response = [];
foreach (db_all('SELECT id, brand, image FROM brands ORDER BY brand ASC') as $row) {
    $response[] = ['brandID' => $row['id'], 'brandName' => $row['brand'], 'brandImage' => $row['image']];
}
json_response(['response' => $response]);
