<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin'])) header("Location: index.php");

if(isset($_POST['department_id'], $_POST['year_level'], $_POST['section_name'])){
    $dept = intval($_POST['department_id']);
    $year = $_POST['year_level'];
    $sec = $_POST['section_name'];

    $stmt = $conn->prepare("INSERT INTO section (year_level, section_name, department_id) VALUES (?,?,?)");
    $stmt->bind_param("ssi",$year,$sec,$dept);
    $stmt->execute();
}

header("Location: dashboard.php?dept=$dept");
exit();
