<?php
session_start();
header('Cache-Control: no-store');
if (!isset($_SESSION['username'], $_SESSION['logout_token'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Home · Y</title>
<link rel="stylesheet" href="assets/style.css?v=y1">
<script defer src="assets/dashboard.js"></script>
</head>
<body>
<header class="top">
<a href="dashboard.php" class="logo">Y</a>
<nav><a href="#home">Home</a><button data-panel="Ranked Leaderboard">Ranked Leaderboard</button><a href="#pass">Battlepass</a><a href="#groups">Groups</a><button data-panel="Post">Post</button></nav>
<button class="icon" data-panel="Messages" aria-label="Messages"></button>
<button class="icon" data-panel="Notifications" aria-label="Notifications"></button>
<span class="avatar" id="me"></span>
<form action="logout.php" method="post">
<input type="hidden" name="token" value="<?= $_SESSION['logout_token'] ?>">
<button>Logout</button>
</form>
</header>
<main class="layout" id="home">
<section class="feed">
<input type="search" aria-label="Search posts" placeholder="Search for a Post…">
<div id="posts"></div><p id="empty" hidden>No matching posts.</p>
</section>
<aside>
<h1>Welcome, <span id="name"><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span>!</h1>
<button class="banner" id="pass" data-panel="Battlepass">SEASON 01<br><strong>Battlepass</strong><br>View rewards →</button>
<section id="groups">
<h2>Suggested groups</h2>
<div class="row"><span class="avatar">P</span>Photography<button>Join</button></div>
<div class="row"><span class="avatar">O</span>Outdoors<button>Join</button></div>
<div class="row"><span class="avatar">D</span>Design Club<button>Join</button></div>
</section>
</aside>
</main>
<footer>© 2026 Y <button data-panel="Privacy">Privacy</button><button data-panel="Terms">Terms</button></footer>
<dialog><h2></h2><p></p><form method="dialog"><textarea aria-label="Write a post or reply" maxlength="500" required></textarea><button class="primary">Post</button></form><button id="close">Close</button></dialog>
</body></html>
