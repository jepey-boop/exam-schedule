<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: login.php");
    exit;
}
?>
<h2>Welcome Student: <?= $_SESSION['student']['username'] ?></h2>
<a href="logout.php">Logout</a>
