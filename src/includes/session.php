<?php
// ----------------------------------------------------------------------------
//  Session bootstrap.
//  FINDING: session cookie is set WITHOUT the HttpOnly flag (A05/A07,
//  CWE-1004), so the stored-XSS payload can read document.cookie and exfil
//  the session. (A secure config would set httponly => true.)
// ----------------------------------------------------------------------------
session_set_cookie_params([
    'httponly' => false,   // intentionally insecure
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/remember.php';
remember_me_check();

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}
