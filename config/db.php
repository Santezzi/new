<?php
// config/db.php

$host = "sqlXXX.infinityfree.com";
$user = "epiz_xxxxx";
$pass = "ВАШ_ПАРОЛЬ";
$dbname = "epiz_xxxxx_english_platform";

// Подключение к базе данных
$conn = new mysqli($host, $user, $pass, $dbname);

// Проверка подключения
if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
}

// Установка кодировки (важно для русского текста)
$conn->set_charset("utf8mb4");
?>