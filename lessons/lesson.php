<?php
session_start();
require_once "../config/db.php";
require_once "../includes/auth.php";

requireLogin();

$id = $_GET['id'];
$lesson = $conn->query("SELECT * FROM lessons WHERE id=$id")->fetch_assoc();
?>

<h1><?= $lesson['title'] ?></h1>
<p><?= $lesson['content'] ?></p>