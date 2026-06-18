<?php
session_start();
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $level = $_POST['level'];

    $conn->query("INSERT INTO lessons (title, content, level)
                  VALUES ('$title','$content','$level')");
}
?>

<form method="POST">
    <input name="title" placeholder="Title">
    <textarea name="content"></textarea>
    <input name="level">
    <button>Add</button>
</form>