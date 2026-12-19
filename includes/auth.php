<?php
// Session and login helpers.
// Require this at the top of any page that needs to know who is logged in
// (signup.php, signin.php, logout.php, and later any page that needs a login).

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,                 // until the browser is closed
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,              // JavaScript can't read the session cookie
        'samesite' => 'Lax',
    ]);
    session_start();
}

// login state

function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

function currentUserId() {
    return isLoggedIn() ? (int)$_SESSION['user_id'] : null;
}

function currentUserName() {
    return isLoggedIn() ? (string)($_SESSION['user_name'] ?? '') : '';
}

function isAdmin() {
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
}

// for pages that need an account (call before any output)
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: signin.php');
        exit;
    }
}

// for admin-only pages (call before any output)
function requireAdmin() {
    if (!isLoggedIn()) {
        header('Location: signin.php');
        exit;
    }
    if (!isAdmin()) {
        http_response_code(403);
        exit('You do not have permission to view this page.');
    }
}

// for signin / signup, no point showing them to someone already logged in
function requireGuest() {
    if (isLoggedIn()) {
        header('Location: universities.php');
        exit;
    }
}

function loginUser($id, $name, $role) {
    session_regenerate_id(true);         // new session id on login stops session fixation
    unset($_SESSION['csrf_token']);
    $_SESSION['user_id']   = (int)$id;
    $_SESSION['user_name'] = (string)$name;
    $_SESSION['user_role'] = (string)$role;   // 'user' or 'admin'
}

function logoutUser() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
}

// CSRF protection: every form that changes something carries this token

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// prints the hidden token input; echo it inside every <form method="post">
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="'
         . htmlspecialchars(csrfToken()) . '">';
}

function verifyCsrf($token) {
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// reads a POST field as a string; someone sending name[]=x would otherwise crash trim()
function postValue($key) {
    return (isset($_POST[$key]) && is_string($_POST[$key])) ? $_POST[$key] : '';
}