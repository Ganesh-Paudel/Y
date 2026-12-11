<?php
// Local command-line utility. Never expose account creation over HTTP.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../db.php';
echo "New username: ";
$name = trim((string) fgets(STDIN));
echo "New demo password (visible while typing): ";
$password = rtrim((string) fgets(STDIN), "\r\n");
if (!preg_match('/^[a-zA-Z0-9_]{1,50}$/D', $name) ||
    strlen($password) < 8 || strlen($password) > 72) {
    exit("Use 1-50 letters, digits or underscores and an 8-72 byte password.\n");
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$db = connectDatabase();
$stmt = $db->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
$stmt->bind_param('ss', $name, $hash);
$stmt->execute();
echo "Account created.\n";
