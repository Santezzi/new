<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Platform - Изучение английского</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="container nav-content">

        <div class="logo">
            <span>EnglishPlatform</span>
        </div>

        <nav class="nav-links">
            <a href="index.php">Главная</a>
            <a href="lessons/beginner.php">Уроки</a>
            <a href="quiz.php">Тесты</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Кабинет</a>
                <a href="logout.php" class="btn-logout">Выйти</a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php" class="btn-primary">Регистрация</a>
            <?php endif; ?>

        </nav>

    </div>
</header>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container hero-content">

        <div class="hero-text">
            <h1>Изучай английский язык <span>интерактивно</span></h1>
            <p>
                Полноценная платформа с уроками, тестами, заданиями и отслеживанием прогресса.
            </p>

            <div class="hero-buttons">
                <a href="register.php" class="btn-primary">Начать бесплатно</a>
                <a href="lessons/beginner.php" class="btn-secondary">Смотреть уроки</a>
            </div>
        </div>

    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <div class="container grid">

        <div class="card">
            <h3>📚 Уроки</h3>
            <p>Пошаговое обучение: от базового до продвинутого уровня.</p>
        </div>

        <div class="card">
            <h3>🧠 Интерактив</h3>
            <p>Задания, тесты и мгновенная проверка ответов.</p>
        </div>

        <div class="card">
            <h3>📊 Прогресс</h3>
            <p>Система отслеживания твоего развития.</p>
        </div>

        <div class="card">
            <h3>🎯 Цели</h3>
            <p>Учись по плану и достигай результатов быстрее.</p>
        </div>

    </div>
</section>

<!-- ABOUT -->
<section class="about">
    <div class="container">
        <h2>Почему наша платформа?</h2>
        <p>
            Это не просто сайт с текстами — это полноценная система обучения с логикой,
            прогрессом, тестами и будущей системой достижений.
        </p>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <p>© 2026 EnglishPlatform. Все права защищены.</p>
    </div>
</footer>

</body>
</html>