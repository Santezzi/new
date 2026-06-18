<?php
// includes/auth.php
session_start();

// Проверка: пользователь залогинен или нет
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Если пользователь НЕ авторизован — отправляем на login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /login.php");
        exit();
    }
}

// Получить данные текущего пользователя
function currentUser($conn) {
    if (!isLoggedIn()) {
        return null;
    }

    $id = $_SESSION['user_id'];

    $sql = "SELECT * FROM users WHERE id = $id LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }

    return null;
}
?>