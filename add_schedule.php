<?php
include 'db.php';

$section_id = $_POST['section_id'];
$exam_type = $_POST['exam_type'];
$subject = $_POST['subject'];
$exam_date = $_POST['exam_date'];
$exam_time = $_POST['exam_time'];
$room = $_POST['room'];

$conn->query("INSERT INTO schedule (section_id, exam_type, subject, exam_date, exam_time, room) 
              VALUES ('$section_id','$exam_type','$subject','$exam_date','$exam_time','$room')");

header("Location: dashboard.php?sec=$section_id");
exit;
?>
