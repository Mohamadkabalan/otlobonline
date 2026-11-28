<?php
require_once __DIR__ . '/auth.php';
require_admin_api(true);

$name = input_str($_POST, 'brandName', 255);
if ($name === '') {
    json_status(false, ['error' => 'Name is required'], 422);
}
$image = store_uploaded_image('file', 'brands');
if ($image === null) {
    json_status(false, ['error' => 'Please upload a JPEG, PNG, GIF or WebP image up to 5 MB'], 422);
}
db_query('INSERT INTO brands (brand, image) VALUES (?, ?)', [$name, $image]);
json_status(true);
