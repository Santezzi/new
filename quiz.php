<?php
session_start();
require_once "config/db.php";
require_once "includes/auth.php";

requireLogin();

// получаем вопросы
$level = $_GET['level'] ?? 'beginner';

$sql = "SELECT * FROM quizzes WHERE level='$level'";
$result = $conn->query($sql);

$questions = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
}

// обработка результата
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $score = 0;

    foreach ($questions as $q) {
        $qid = $q['id'];

        if (isset($_POST["q$qid"]) && $_POST["q$qid"] == $q['correct_answer']) {
            $score++;
        }
    }

    $user_id = $_SESSION['user_id'];

    $conn->query("INSERT INTO results (user_id, score)
                  VALUES ($user_id, $score)");

    header("Location: quiz.php?result=$score");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Quiz</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <div class="logo">EnglishPlatform</div>
        <nav class="nav-links">
            <a href="dashboard.php">Кабинет</a>
            <a href="logout.php">Выйти</a>
        </nav>
    </div>
</header>
<div class="container">
    <h2>Выбери уровень теста</h2>

    <a href="quiz.php?level=beginner">Beginner</a><br>
    <a href="quiz.php?level=intermediate">Intermediate</a><br>
    <a href="quiz.php?level=advanced">Advanced</a>
</div>
<section class="hero">
    <div class="container">
        <h1>🧪 English Quiz</h1>

        <?php if (isset($_GET['result'])): ?>
            <h2>Твой результат: <?php echo $_GET['result']; ?> / <?php echo count($questions); ?></h2>
        <?php endif; ?>
    </div>
</section>

<section class="features">
    <div class="container">

        <form method="POST">

            <?php foreach ($questions as $q): ?>

                <div class="card">
                    <h3><?php echo $q['question']; ?></h3>

                    <label>
                        <input type="radio" name="q<?php echo $q['id']; ?>" value="A">
                        <?php echo $q['option_a']; ?>
                    </label><br>

                    <label>
                        <input type="radio" name="q<?php echo $q['id']; ?>" value="B">
                        <?php echo $q['option_b']; ?>
                    </label><br>

                    <label>
                        <input type="radio" name="q<?php echo $q['id']; ?>" value="C">
                        <?php echo $q['option_c']; ?>
                    </label>

                </div>

            <?php endforeach; ?>

            <button type="submit" class="btn-primary" style="margin-top:20px;">
                Отправить
            </button>

        </form>

    </div>
</section>

</body>
</html>