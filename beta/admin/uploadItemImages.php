<?php
// Replaces an existing item image, or adds a new one when imageID is unknown.
require_once __DIR__ . '/auth.php';
require_admin_api(true);

$itemID = input_int($_POST, 'itemID', 1);
$imageID = input_int($_POST, 'imageID', 1);
if ($itemID === null) {
    json_status(false, ['error' => 'Invalid item'], 422);
}
$path = store_uploaded_image('file', 'items');
if ($path === null) {
    json_status(false, ['error' => 'Please upload a JPEG, PNG, GIF or WebP image up to 5 MB'], 422);
}

$existing = $imageID === null ? null : db_one('SELECT id FROM itemimages WHERE id = ? AND itemID = ?', [$imageID, $itemID]);
if ($existing) {
    db_query('UPDATE itemimages SET link = ? WHERE id = ?', [$path, $imageID]);
} else {
    db_query('INSERT INTO itemimages (link, itemID, main) VALUES (?, ?, 0)', [$path, $itemID]);
}
json_status(true, ['ImagePath' => $path]);
