<?php
require_once __DIR__ . '/app.php';

logout_session();
header('Location: index.php');
exit;
