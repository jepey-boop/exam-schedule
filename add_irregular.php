<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin'])) header("Location: index.php");

if(isset($_POST['student_name'])){
    $name = $_POST['student_name'];
    $course = $_POST['course'];
    $year = $_POST['year_level'];
    $section = $_POST['section_name'];
    $subject = $_POST['subject'];
    $date = $_POST['exam_date'];
    $time = $_POST['exam_time'];
    $room = $_POST['room'];

    $stmt = $conn->prepare("INSERT INTO irregulars (student_name, course, year_level, section_name, subject, exam_date, exam_time, room) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssss",$name,$course,$year,$section,$subject,$date,$time,$room);
    $stmt->execute();
}

header("Location: irregular.php");
exit();
