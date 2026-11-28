<?php
// Kept for existing includes: loads the shared bootstrap and exposes the
// database connection as $con.
require_once __DIR__ . '/../app.php';

$con = db();
