<?php
include 'db.php';
if(isset($_GET['id']) && isset($_GET['dept'])){
    $id = $_GET['id'];
    $dept_id = $_GET['dept'];

    $conn->query("DELETE FROM section WHERE id=$id");
    header("Location: dashboard.php?dept=$dept_id");
    exit;
}
?>
