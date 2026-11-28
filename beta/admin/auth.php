<?php
// Access control for the admin panel. Every admin page and endpoint includes
// this file and calls one of the guards before doing anything else.
require_once __DIR__ . '/config.php';

function is_admin(): bool
{
    start_session();
    return !empty($_SESSION['admin_id']);
}

/** For HTML pages: send anonymous visitors to the login form. */
function require_admin_page(): void
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * For AJAX endpoints: answer 401 to anonymous callers, and require POST plus
 * a valid CSRF token when $mutating is true.
 */
function require_admin_api(bool $mutating = false): void
{
    if (!is_admin()) {
        json_status(false, ['error' => 'Unauthorized'], 401);
    }
    if ($mutating) {
        require_post_with_csrf();
    }
}
