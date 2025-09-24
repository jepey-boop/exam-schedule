<?php
include 'db.php';
if(isset($_GET['id']) && isset($_GET['sec'])){
    $id = $_GET['id'];
    $sec_id = $_GET['sec'];

    $conn->query("DELETE FROM schedule WHERE id=$id");
    header("Location: dashboard.php?sec=$sec_id");
    exit;
}
?>
