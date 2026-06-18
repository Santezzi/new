<?php
session_start();
require_once "../config/db.php";

$users = $conn->query("SELECT * FROM users");
while ($u = $users->fetch_assoc()) {
    echo $u['username'] . " | XP: " . $u['xp'] . "<br>";
}