<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin'])) header("Location: index.php");

if(isset($_POST['id'], $_POST['year_level'], $_POST['section_name'])){
    $id = intval($_POST['id']);
    $year = $_POST['year_level'];
    $sec = $_POST['section_name'];

    $stmt = $conn->prepare("UPDATE section SET year_level=?, section_name=? WHERE id=?");
    $stmt->bind_param("ssi",$year,$sec,$id);
    $stmt->execute();

    // Get department_id for redirect
    $dept_id = $conn->query("SELECT department_id FROM section WHERE id=$id")->fetch_assoc()['department_id'];
    header("Location: dashboard.php?dept=$dept_id");
    exit();
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $sec = $conn->query("SELECT * FROM section WHERE id=$id")->fetch_assoc();
    if(!$sec) die("Section not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Section</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container col-4">
<h3>Edit Section</h3>
<form method="POST">
<input type="hidden" name="id" value="<?=$sec['id']?>">
<input type="text" name="year_level" class="form-control mb-2" value="<?=$sec['year_level']?>" required>
<input type="text" name="section_name" class="form-control mb-2" value="<?=$sec['section_name']?>" required>
<button class="btn btn-success w-100">Update Section</button>
<a href="dashboard.php?dept=<?=$sec['department_id']?>" class="btn btn-secondary w-100 mt-2">Cancel</a>
</form>
</div>
</body>
</html>
