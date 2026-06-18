<?php
// includes/functions.php

// Очистка пользовательского ввода (защита от XSS)
function clean($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Проверка длины строки
function checkLength($str, $min = 3, $max = 255) {
    $len = mb_strlen($str);
    return ($len >= $min && $len <= $max);
}

// Хэширование пароля
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Проверка пароля
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Перенаправление
function redirect($url) {
    header("Location: $url");
    exit();
}

// Генерация случайного токена (можно для будущих функций)
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}
?>