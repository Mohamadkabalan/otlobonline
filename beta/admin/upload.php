<?php
// Replaces the image of a category, brand or slider banner.
require_once __DIR__ . '/auth.php';
require_admin_api(true);

$targets = [
    'categories' => ['column' => 'image', 'dir' => 'categories'],
    'brands' => ['column' => 'image', 'dir' => 'brands'],
    'banners' => ['column' => 'Image', 'dir' => 'slider'],
];
$table = input_str($_POST, 'table', 64);
$id = input_int($_POST, 'id', 1);
if (!isset($targets[$table]) || $id === null) {
    json_status(false, ['error' => 'Unknown upload target'], 422);
}

$path = store_uploaded_image('file', $targets[$table]['dir']);
if ($path === null) {
    json_status(false, ['error' => 'Please upload a JPEG, PNG, GIF or WebP image up to 5 MB'], 422);
}
// Table and column names come from $targets, not from the request.
db_query("UPDATE `$table` SET `{$targets[$table]['column']}` = ? WHERE id = ?", [$path, $id]);
json_status(true, ['ImagePath' => $path]);
