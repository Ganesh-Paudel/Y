<?php
session_start();
require_once __DIR__ . '/db.php';
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $error = 'Invalid username or password.';
    if ($username !== '' && $password !== '' && strlen($password) <= 72 && strpos($password, "\0") === false) {
        try {
            $db = connectDatabase();
            // Keep user input separate from SQL and use the stored spelling for display.
            $stmt = $db->prepare('SELECT username, password_hash FROM users WHERE username = ?');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->bind_result($name, $hash);
            if ($stmt->fetch() && password_verify($password, $hash)) {
                session_regenerate_id(true);
                $_SESSION['username'] = $name;
                $_SESSION['logout_token'] = bin2hex(random_bytes(32));
                header('Location: dashboard.php');
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            error_log('Login database error code ' . $e->getCode());
            $error = 'Login is temporarily unavailable. Please try again later.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Log in · Y</title>
<link rel="stylesheet" href="assets/style.css?v=y1">
<script defer src="assets/login.js?v=y1"></script>
</head>
<body class="login">
<header><strong class="logo">Y</strong><button data-info="Enter the username and password provided by your account administrator.">Need help?</button></header>
<main>
<h1>Welcome back</h1>
<p>Log in to your account to continue</p>
<?php if ($error !== ''): ?>
<p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form method="post" action="login.php">
<label for="username">Username</label>
<input id="username" name="username" placeholder="Enter your username" autocomplete="username" required maxlength="50" value="<?= htmlspecialchars($username, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
<label for="password">Password</label>
<div class="field">
<input id="password" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required>
<button type="button" id="toggle" aria-label="Show password" hidden>
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/><circle cx="12" cy="12" r="3"/><path id="slash" d="M3 3L21 21"/></svg>
</button></div>
<div class="row options">
<label><input type="checkbox" id="remember"> Remember username</label>
<button type="button" data-info="Ask your account administrator to reset your password.">Forgot password?</button>
</div>
<button class="primary">Log in</button>
</form>
<p class="signup">Don't have an account? <button data-info="Ask your administrator to create a Y account for you.">Sign up</button></p>
</main>
<dialog><p></p><form method="dialog"><button class="primary">Close</button></form></dialog>
</body></html>
