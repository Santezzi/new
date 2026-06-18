<?php
session_start();
require_once "config/db.php";
require_once "includes/auth.php";

requireLogin();

$user = currentUser($conn);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAV -->
<header class="navbar">
    <div class="container nav-content">

        <div class="logo">EnglishPlatform</div>

        <nav class="nav-links">
            <a href="index.php">Главная</a>
            <a href="lessons/beginner.php">Уроки</a>
            <a href="quiz.php">Тесты</a>
            <a href="logout.php" class="btn-logout">Выйти</a>
        </nav>

    </div>
</header>

<!-- DASHBOARD -->
<section class="hero">
    <div class="container">

        <h1>Добро пожаловать, <span>
            <?php echo $user['username']; ?>
        </span> 👋</h1>

        <p>Это твой личный кабинет обучения</p>

    </div>
</section>

<!-- CARDS -->
<section class="features">
    <div class="container grid">

        <div class="card">
            <h3>📚 Уроки</h3>
            <p>Начни изучение английского с базового уровня</p>
            <a href="lessons/beginner.php" class="btn-primary">Открыть</a>
        </div>

        <div class="card">
            <h3>🧪 Тесты</h3>
            <p>Проверь свои знания</p>
            <a href="quiz.php" class="btn-primary">Пройти</a>
        </div>

        <div class="card">
            <h3>📊 Прогресс</h3>
            <p>Твоя статистика обучения (пока в разработке)</p>
        </div>

    </div>
</section>
<div class="container">
    <h2>📚 Выбор уровня</h2>

    <div class="grid">

        <a href="lessons/beginner.php" class="card">
            <h3>🟢 Beginner</h3>
            <p>Уровень 1</p>
        </a>

        <a href="lessons/intermediate.php" class="card">
            <h3>🟡 Intermediate</h3>
            <p>Уровень 2</p>
        </a>

        <a href="lessons/advanced.php" class="card">
            <h3>🔴 Advanced</h3>
            <p>Уровень 3</p>
        </a>

    </div>
</div>


<!-- FOOTER -->
<footer class="footer">
    <p>© 2026 EnglishPlatform</p>
</footer>

</body>
</html>