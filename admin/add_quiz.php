<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $question = $_POST['question'];
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $correct = $_POST['correct'];

    $sql = "INSERT INTO quizzes (question, option_a, option_b, option_c, correct_answer)
            VALUES ('$question', '$a', '$b', '$c', '$correct')";

    if ($conn->query($sql)) {
        $message = "Вопрос добавлен!";
    } else {
        $message = "Ошибка!";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить тест</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container" style="max-width:600px;margin-top:50px;">

    <h2>Добавить вопрос</h2>

    <p><?php echo $message; ?></p>

    <form method="POST">

        <input type="text" name="question" placeholder="Вопрос"
               style="width:100%;padding:10px;margin:10px 0;">

        <input type="text" name="a" placeholder="Ответ A"
               style="width:100%;padding:10px;margin:10px 0;">

        <input type="text" name="b" placeholder="Ответ B"
               style="width:100%;padding:10px;margin:10px 0;">

        <input type="text" name="c" placeholder="Ответ C"
               style="width:100%;padding:10px;margin:10px 0;">

        <select name="correct" style="width:100%;padding:10px;margin:10px 0;">
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
        </select>

        <button class="btn-primary" style="width:100%;">
            Добавить
        </button>

    </form>

</div>

</body>
</html>