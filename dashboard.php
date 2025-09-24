<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user'])) header("Location: login.php");

$isAdmin = ($_SESSION['user']['role'] === 'admin');

// Departments
$departments = $conn->query("SELECT * FROM department");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Exam Scheduler</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="school-header d-flex align-items-center p-3">
    <img src="mmaci logo.png" alt="MMACI Logo" width="60" height="60" class="me-3">
    <h2>Merchant Marine Academy of Caraga INC</h2>
</div>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-3 sidebar">
      <h4>Departments</h4>
      <ul class="list-group mb-3">
        <?php while($d = $departments->fetch_assoc()): ?>
          <li class="list-group-item">
            <a href="dashboard.php?dept=<?=$d['id']?>"><?=$d['name']?></a>
          </li>
        <?php endwhile; ?>
      </ul>

      <?php if($isAdmin): ?>
      <form action="add_department.php" method="POST">
        <div class="mb-2">
          <input type="text" class="form-control" name="dept_name" placeholder="New Department" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Add Department</button>
      </form>
      <hr>
      <?php endif; ?>

      <a href="dashboard.php?irreg=1" class="btn btn-info w-100 mt-3">For Irregular Students</a>
      <a href="logout.php" class="btn btn-outline-danger w-100 mt-2">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="col-9 main-content">
      <?php
      if(isset($_GET['dept'])){
          $dept_id = $_GET['dept'];
          $dept = $conn->query("SELECT * FROM department WHERE id=$dept_id")->fetch_assoc();
          echo "<h3>".$dept['name']." Course</h3>";

          $sections = $conn->query("SELECT * FROM section WHERE department_id=$dept_id");
          echo "<h5>Sections:</h5><ul>";
          while($s = $sections->fetch_assoc()){
            echo "<li><a href='dashboard.php?dept=$dept_id&sec=".$s['id']."'>".$s['year_level']." - ".$s['section_name']."</a></li>";
          }
          echo "</ul>";

          if($isAdmin):
          echo '<form action="add_section.php" method="POST" class="mt-3">
                  <input type="hidden" name="department_id" value="'.$dept_id.'">
                  <div class="row g-2">
                    <div class="col"><input type="text" class="form-control" name="year_level" placeholder="Year Level"></div>
                    <div class="col"><input type="text" class="form-control" name="section_name" placeholder="Section"></div>
                    <div class="col-auto"><button class="btn btn-success">Add Section</button></div>
                  </div>
                </form>';
          endif;
      }

      // Schedule tabs (Prelim, Midterm, Pre-Final, Final)
      if(isset($_GET['sec'])){
          $sec_id = $_GET['sec'];
          $exam_types = ["Prelim","Midterm","Pre-Final","Final"];
          echo "<h4>Exam Schedule</h4>";
          echo '<ul class="nav nav-tabs">';
          foreach($exam_types as $i=>$type){
              $active = ($i==0) ? "active" : "";
              echo '<li class="nav-item"><a class="nav-link '.$active.'" data-bs-toggle="tab" href="#tab'.$i.'">'.$type.'</a></li>';
          }
          echo '</ul><div class="tab-content mt-3">';
          foreach($exam_types as $i=>$type){
              $active = ($i==0) ? "show active" : "";
              echo '<div class="tab-pane fade '.$active.'" id="tab'.$i.'">';
              $schedule = $conn->query("SELECT * FROM schedule WHERE section_id=$sec_id AND exam_type='$type'");
              echo "<table class='table table-bordered'><tr><th>Subject</th><th>Date</th><th>Time</th><th>Room</th>";
              if($isAdmin) echo "<th>Action</th>";
              echo "</tr>";
              while($sch = $schedule->fetch_assoc()){
                  echo "<tr>
                          <td>".$sch['subject']."</td>
                          <td>".$sch['exam_date']."</td>
                          <td>".$sch['exam_time']."</td>
                          <td>".$sch['room']."</td>";
                  if($isAdmin)
                      echo "<td><a href='delete_schedule.php?id=".$sch['id']."&sec=$sec_id' class='btn btn-sm btn-danger'>Delete</a></td>";
                  echo "</tr>";
              }
              echo "</table>";

              if($isAdmin):
              echo '<form action="add_schedule.php" method="POST">
                      <input type="hidden" name="section_id" value="'.$sec_id.'">
                      <input type="hidden" name="exam_type" value="'.$type.'">
                      <div class="row g-2">
                        <div class="col"><input type="text" name="subject" class="form-control" placeholder="Subject"></div>
                        <div class="col"><input type="date" name="exam_date" class="form-control"></div>
                        <div class="col"><input type="text" name="exam_time" class="form-control" placeholder="8:00-9:00"></div>
                        <div class="col"><input type="text" name="room" class="form-control" placeholder="Room"></div>
                        <div class="col-auto"><button class="btn btn-primary">Add</button></div>
                      </div>
                    </form>';
              endif;

              echo '</div>';
          }
          echo '</div>';
      }

      // Irregular students
      if(isset($_GET['irreg'])){
          echo "<h3>Irregular Students</h3>";
          if($isAdmin) echo '<a href="dashboard.php" class="btn btn-secondary mb-3">Back to Regular</a>';

          $students = $conn->query("SELECT * FROM irregulars ORDER BY id DESC");
          echo "<table class='table table-bordered'><tr>
                  <th>Name</th><th>Course</th><th>Year</th><th>Section</th>
                  <th>Subject</th><th>Date</th><th>Time</th><th>Room</th>";
          if($isAdmin) echo "<th>Actions</th>";
          echo "</tr>";
          while($s = $students->fetch_assoc()){
              echo "<tr>
                      <td>{$s['student_name']}</td>
                      <td>{$s['course']}</td>
                      <td>{$s['year_level']}</td>
                      <td>{$s['section_name']}</td>
                      <td>{$s['subject']}</td>
                      <td>{$s['exam_date']}</td>
                      <td>{$s['exam_time']}</td>
                      <td>{$s['room']}</td>";
              if($isAdmin)
                  echo "<td>
                          <a href='edit_irregular.php?id={$s['id']}' class='btn btn-sm btn-warning'>Edit</a>
                          <a href='delete_irregular.php?id={$s['id']}' class='btn btn-sm btn-danger'>Delete</a>
                        </td>";
              echo "</tr>";
          }
          echo "</table>";
      }
      ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
