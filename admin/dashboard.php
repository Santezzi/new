<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">

        <div class="logo">Admin Panel</div>

        <nav class="nav-links">
            <a href="add_quiz.php">Добавить тест</a>
            <a href="logout.php">Выйти</a>
        </nav>

    </div>
</header>

<section class="hero">
    <div class="container">
        <h1>👨‍💻 Админ панель</h1>
        <p>Управление платформой</p>
    </div>
</section>

</body>
</html>