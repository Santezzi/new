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
    <title>Intermediate Level</title>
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
        <h1>📘 Intermediate Level</h1>
        <p>Грамматика и расширенные выражения</p>
    </div>
</section>

<section class="features">
    <div class="container grid">

        <div class="card">
            <h3>⏳ Tenses</h3>
            <p>Past / Present / Future</p>
        </div>

        <div class="card">
            <h3>🧠 Grammar</h3>
            <p>Углублённая грамматика</p>
        </div>

        <div class="card">
            <h3>💬 Conversations</h3>
            <p>Диалоги и практика</p>
        </div>

    </div>
</section>
<div class="container" style="margin-top:30px; text-align:center;">

    <h2>🧪 Проверь себя</h2>

    <p>Пройди тест по уровню Intermediate</p>

    <a href="../quiz.php?level=intermediate" class="btn-primary">
        Начать тест
    </a>

</div>
<a href="../quiz.php?level=intermediate">Тест</a>


<footer class="footer">
    <p>Intermediate Level</p>
</footer>

</body>
</html>