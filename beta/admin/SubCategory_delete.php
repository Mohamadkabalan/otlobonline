<?php
require_once __DIR__ . '/auth.php';
require_admin_api(true);

$id = input_int($_POST, 'id', 1);
if ($id === null) {
    json_status(false, ['error' => 'Invalid id'], 422);
}
db_query('DELETE FROM `subcategories` WHERE id = ?', [$id]);
json_status(db_affected_rows() > 0);
