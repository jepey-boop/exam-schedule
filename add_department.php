<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin'])) header("Location: index.php");

if(isset($_POST['dept_name'])){
    $name = $_POST['dept_name'];
    $stmt = $conn->prepare("INSERT INTO department (name) VALUES (?)");
    $stmt->bind_param("s",$name);
    $stmt->execute();
}

header("Location: dashboard.php");
exit();
