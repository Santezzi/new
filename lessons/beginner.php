<?php
session_start();
require_once "../config/db.php";
require_once "../includes/auth.php";

requireLogin();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Beginner Level</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <div class="logo">EnglishPlatform</div>

        <nav class="nav-links">
            <a href="../dashboard.php">Кабинет</a>
            <a href="../logout.php" class="btn-logout">Выйти</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="container">
        <h1>📚 Beginner Level</h1>
        <p>Базовые слова и простые фразы</p>
    </div>
</section>

<section class="features">
    <div class="container grid">

        <div class="card">
            <h3>👋 Greetings</h3>
            <p>Hello, Hi, Good morning</p>
        </div>

        <div class="card">
            <h3>😊 Introductions</h3>
            <p>My name is..., I am from...</p>
        </div>

        <div class="card">
            <h3>❓ Basic Questions</h3>
            <p>What is your name?</p>
        </div>

        <div class="card">
            <h3>🧪 Mini Test</h3>
            <p>Проверь себя по теме</p>
            <a href="../quiz.php" class="btn-primary">Начать тест</a>
        </div>

    </div>
</section>


<footer class="footer">
    <p>Beginner Level - EnglishPlatform</p>
</footer>

</body>
</html>