<?php
session_start();
require_once "../config/db.php";

// вход админа
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        $admin = $result->fetch_assoc();

        if ($password == $admin['password']) {
            $_SESSION['admin'] = $admin['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Неверный пароль!";
        }

    } else {
        $message = "Админ не найден!";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container" style="max-width:400px;margin-top:100px;">

    <h2>Админ вход</h2>

    <p style="color:red;"><?php echo $message; ?></p>

    <form method="POST">

        <input type="text" name="username" placeholder="Логин"
               style="width:100%;padding:10px;margin:10px 0;">

        <input type="password" name="password" placeholder="Пароль"
               style="width:100%;padding:10px;margin:10px 0;">

        <button class="btn-primary" style="width:100%;">
            Войти
        </button>

    </form>

</div>

</body>
</html>