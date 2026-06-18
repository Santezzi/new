<?php
session_start();
require_once "config/db.php";
require_once "includes/functions.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = clean($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Заполните все поля!";
    } else {

        $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {

            $user = $result->fetch_assoc();

            if (verifyPassword($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header("Location: dashboard.php");
                exit();

            } else {
                $message = "Неверный пароль!";
            }

        } else {
            $message = "Пользователь не найден!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container" style="max-width:400px; margin-top:100px;">

    <h2>Вход в систему</h2>

    <p style="color:#38bdf8;"><?php echo $message; ?></p>

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required
               style="width:100%;padding:10px;margin:10px 0;">

        <input type="password" name="password" placeholder="Пароль" required
               style="width:100%;padding:10px;margin:10px 0;">

        <button type="submit" class="btn-primary" style="width:100%;">
            Войти
        </button>

    </form>

    <p style="margin-top:10px;">
        Нет аккаунта? <a href="register.php" style="color:#38bdf8;">Регистрация</a>
    </p>

</div>

</body>
</html>