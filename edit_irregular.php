<?php
include 'db.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $conn->query("DELETE FROM irregulars WHERE id=$id");
    header("Location: dashboard.php?irreg=1");
    exit;
}
?>
