<?php
// Contact form handler (contact-us.php).
require_once __DIR__ . '/app.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: contact-us.php');
    exit;
}
if (!csrf_valid()) {
    http_response_code(403);
    exit('Your session expired. Please go back, reload the page and try again.');
}
if (!rate_limit('contact:' . client_ip(), 5, 3600)) {
    http_response_code(429);
    exit('Too many messages. Please try again later.');
}

$email = input_str($_POST, 'email', 254);
// Strip line breaks so nothing can be injected into the mail headers or subject.
$name = str_replace(["\r", "\n"], ' ', input_str($_POST, 'name', 100));
$subject = str_replace(["\r", "\n"], ' ', input_str($_POST, 'subject', 150));
$phone = str_replace(["\r", "\n"], ' ', input_str($_POST, 'phone', 30));
$message = input_str($_POST, 'message', 5000);
if ($name === '' || $message === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    http_response_code(422);
    exit('Please enter your name, a valid email address and a message.');
}

$recipient = env_value('CONTACT_EMAIL', '');
$from = env_value('MAIL_FROM', '');
if ($recipient === '' || $from === '') {
    error_log('Contact form: CONTACT_EMAIL and MAIL_FROM must be set in .env');
    http_response_code(503);
    exit('The contact form is not available right now. Please email us instead.');
}

$body = "From: $name <$email>\nPhone: $phone\nSubject: $subject\n\n$message\n";
$headers = ['From' => $from, 'Reply-To' => $email, 'Content-Type' => 'text/plain; charset=UTF-8'];
if (!mail($recipient, 'Contact form: ' . ($subject !== '' ? $subject : $name), $body, $headers)) {
    http_response_code(500);
    exit('Your message could not be sent. Please try again later.');
}
header('Location: thankyou.html');
exit;
