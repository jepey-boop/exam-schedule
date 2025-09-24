<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin'])) header("Location: index.php");

// Get all irregular students
$students = $conn->query("SELECT * FROM irregulars ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Irregular Students</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
<h3>Irregular Students</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<!-- Add Student Form -->
<h5>Add New Irregular Student</h5>
<form action="add_irregular.php" method="POST" class="row g-2 mb-4">
  <div class="col"><input type="text" name="student_name" class="form-control" placeholder="Student Name" required></div>
  <div class="col"><input type="text" name="course" class="form-control" placeholder="Course"></div>
  <div class="col"><input type="text" name="year_level" class="form-control" placeholder="Year Level"></div>
  <div class="col"><input type="text" name="section_name" class="form-control" placeholder="Section"></div>
  <div class="col"><input type="text" name="subject" class="form-control" placeholder="Subject"></div>
  <div class="col"><input type="date" name="exam_date" class="form-control"></div>
  <div class="col"><input type="time" name="exam_time" class="form-control"></div>
  <div class="col"><input type="text" name="room" class="form-control" placeholder="Room"></div>
  <div class="col-auto"><button class="btn btn-success">Add Student</button></div>
</form>

<!-- Students List -->
<h5>Existing Irregular Students</h5>
<table class="table table-bordered">
<tr>
<th>Name</th>
<th>Course</th>
<th>Year</th>
<th>Section</th>
<th>Subject</th>
<th>Date</th>
<th>Time</th>
<th>Room</th>
<th>Actions</th>
</tr>
<?php while($s = $students->fetch_assoc()): ?>
<tr>
<td><?=$s['student_name']?></td>
<td><?=$s['course']?></td>
<td><?=$s['year_level']?></td>
<td><?=$s['section_name']?></td>
<td><?=$s['subject']?></td>
<td><?=$s['exam_date']?></td>
<td><?=$s['exam_time']?></td>
<td><?=$s['room']?></td>
<td>
  <a href="edit_irregular.php?id=<?=$s['id']?>" class="btn btn-sm btn-warning">Edit</a>
  <a href="delete_irregular.php?id=<?=$s['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
