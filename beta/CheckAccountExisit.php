<?php
// Used by the sign-up form to warn when an email is already registered.
require_once __DIR__ . '/app.php';
require_post();

if (!rate_limit('email-check:' . client_ip(), 30, 300)) {
    json_status(false, ['error' => 'Too many requests'], 429);
}
$email = mb_strtolower(input_str($_POST, 'username', 255));
json_status(db_one('SELECT id FROM clients WHERE LOWER(email) = ?', [$email]) !== null);
