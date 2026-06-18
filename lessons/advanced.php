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
    <title>Advanced Level</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <div class="logo">EnglishPlatform</div>

        <nav class="nav-links">
            <a href="../dashboard.php">Кабинет</a>
            <a href="../logout.php">Выйти</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="container">
        <h1>📗 Advanced Level</h1>
        <p>Свободное владение языком</p>
    </div>
</section>

<section class="features">
    <div class="container grid">

        <div class="card">
            <h3>📰 Articles</h3>
            <p>Чтение сложных текстов</p>
        </div>

        <div class="card">
            <h3>🎤 Speaking</h3>
            <p>Разговорная практика</p>
        </div>

        <div class="card">
            <h3>🧠 Fluency</h3>
            <p>Полная свобода речи</p>
        </div>

    </div>
</section>
<div class="container" style="margin-top:30px; text-align:center;">

    <h2>🧪 Advanced Test</h2>

    <p>Проверь знания на продвинутом уровне</p>

    <a href="../quiz.php?level=advanced" class="btn-primary">
        Начать тест
    </a>

</div>
<a href="../quiz.php?level=advanced">Тест</a>

<footer class="footer">
    <p>Advanced Level</p>
</footer>

</body>
</html>