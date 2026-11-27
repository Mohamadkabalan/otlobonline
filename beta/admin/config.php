<?php

require_once __DIR__ . '/../env.php';

$con = mysqli_connect(
    env_value('DB_HOST', 'localhost'),
    env_value('DB_USERNAME'),
    env_value('DB_PASSWORD'),
    env_value('DB_DATABASE', 'otlobOnline')
);
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
