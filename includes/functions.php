<?php
require_once __DIR__ . '/config.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_admin()
{
    return isset($_SESSION['admin']);
}

function require_admin()
{
    if (!is_admin()) {
        header('Location: login.php');
        exit();
    }
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function check_csrf()
{
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(400);
        exit('Invalid request. Please go back and try again.');
    }
}

function flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function show_flash()
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<p class="flash flash-' . e($f['type']) . '">' . e($f['message']) . '</p>';
}

/** Gallery image files, newest first. */
function gallery_files()
{
    $files = glob(UPLOAD_DIR . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) ?: [];
    usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a) ?: strcmp($a, $b));
    return array_map('basename', $files);
}

/** A file name that is safe to use inside the uploads folder, or null. */
function safe_filename($name)
{
    if (!is_string($name) || !preg_match('/^[A-Za-z0-9_-]+\.(jpe?g|png|gif|webp)$/i', $name)) {
        return null;
    }
    return $name;
}
