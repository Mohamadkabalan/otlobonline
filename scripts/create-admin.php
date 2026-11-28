<?php
/**
 * Create or reset an admin panel user with a hashed password.
 *
 *   php scripts/create-admin.php admin@example.com "First" "Last"
 *
 * The password is read from the terminal without echo, or from the first line
 * of standard input when not run interactively.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../beta/app.php';

[$script, $email, $first, $last] = array_pad($argv, 4, '');
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || $first === '') {
    fwrite(STDERR, "Usage: php scripts/create-admin.php <email> <first name> [last name]\n");
    exit(2);
}

function read_secret(string $prompt): string
{
    $interactive = function_exists('posix_isatty') && posix_isatty(STDIN);
    if ($interactive) {
        fwrite(STDERR, $prompt);
        shell_exec('stty -echo');
    }
    $value = rtrim((string) fgets(STDIN), "\r\n");
    if ($interactive) {
        shell_exec('stty echo');
        fwrite(STDERR, "\n");
    }
    return $value;
}

$password = read_secret('Password (at least 12 characters): ');
if (strlen($password) < 12) {
    fwrite(STDERR, "The password must be at least 12 characters.\n");
    exit(1);
}
if (function_exists('posix_isatty') && posix_isatty(STDIN) && read_secret('Repeat password: ') !== $password) {
    fwrite(STDERR, "The passwords do not match.\n");
    exit(1);
}

$email = mb_strtolower($email);
$hash = password_hash($password, PASSWORD_DEFAULT);
$existing = db_one('SELECT ID FROM users WHERE LOWER(email) = ?', [$email]);
if ($existing) {
    db_query('UPDATE users SET first_name = ?, last_name = ?, password = ? WHERE ID = ?', [$first, $last, $hash, $existing['ID']]);
    echo "Updated admin user $email\n";
} else {
    db_query('INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, 1)', [$first, $last, $email, $hash]);
    echo "Created admin user $email\n";
}
