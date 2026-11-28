<?php
require_once __DIR__ . '/auth.php';
require_admin_api(true);

$title = input_str($_POST, 'title', 255);
$description = input_str($_POST, 'Description', 2000);
$image = store_uploaded_image('file', 'slider');
if ($image === null) {
    json_status(false, ['error' => 'Please upload a JPEG, PNG, GIF or WebP image up to 5 MB'], 422);
}
db_query('INSERT INTO banners (Title, Description, Image) VALUES (?, ?, ?)', [$title, $description, $image]);
json_status(true);
