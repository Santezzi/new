<?php
session_start();
require_once "config/db.php";
require_once "includes/functions.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = clean($_POST['username']);
    $email = clean($_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        $message = "Заполните все поля!";
    } else {

        $hashedPassword = hashPassword($password);

        $sql = "INSERT INTO users (username, email, password)
                VALUES ('$username', '$email', '$hashedPassword')";

        if ($conn->query($sql)) {
            $message = "Регистрация успешна! Теперь войдите.";
        } else {
            $message = "Ошибка: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container" style="max-width:400px; margin-top:100px;">

    <h2>Регистрация</h2>

    <p style="color:#38bdf8;"><?php echo $message; ?></p>

    <form method="POST">

        <input type="text" name="username" placeholder="Имя" required
               style="width:100%;padding:10px;margin:10px 0;">

        <input type="email" name="email" placeholder="Email" required
               style="width:100%;padding:10px;margin:10px 0;">

        <input type="password" name="password" placeholder="Пароль" required
               style="width:100%;padding:10px;margin:10px 0;">

        <button type="submit" class="btn-primary" style="width:100%;">
            Зарегистрироваться
        </button>

    </form>

    <p style="margin-top:10px;">
        Уже есть аккаунт? <a href="login.php" style="color:#38bdf8;">Войти</a>
    </p>

</div>

</body>
</html>