<?php
require_once __DIR__ . '/../app.php';

logout_session();
header('Location: login.php');
exit;
