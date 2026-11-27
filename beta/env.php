<?php
// Minimal .env loader. Reads KEY=VALUE lines from the .env file in the project root
// (copy .env.example to .env; it is git-ignored and blocked from the web by .htaccess).
// Variables already set by the web server win over the file.
if (!function_exists('env_value')) {
    $envFile = dirname(__DIR__) . '/.env';
    if (is_readable($envFile)) {
        foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            list($key, $value) = array_map('trim', explode('=', $line, 2));
            $value = trim($value, "\"'");
            if (getenv($key) === false) {
                putenv($key . '=' . $value);
            }
        }
    }

    function env_value($key, $default = null)
    {
        $value = getenv($key);
        return $value === false ? $default : $value;
    }
}
