<?php
session_start();
// Only accept the signed-in user's dashboard form.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['logout_token'])
    && is_string($_POST['token'] ?? null) && hash_equals($_SESSION['logout_token'], $_POST['token'])) {
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'],
        $cookie['secure'], $cookie['httponly']);
    session_destroy();
}
header('Location: login.php');
exit;
