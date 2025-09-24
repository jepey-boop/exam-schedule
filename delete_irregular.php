<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin'])) header("Location: index.php");

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM irregulars WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

header("Location: irregular.php");
exit();
