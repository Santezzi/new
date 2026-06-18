<?php
session_start();
require_once "config/db.php";
require_once "includes/auth.php";

requireLogin();

$user = currentUser($conn);
?>

<h1>Профиль</h1>
<p>Имя: <?= $user['username'] ?></p>
<p>Email: <?= $user['email'] ?></p>
<p>XP: <?= $user['xp'] ?></p>
<p>Level: <?= $user['level'] ?></p>