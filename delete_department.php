<?php
include 'db.php';
if(isset($_GET['id'])){
    $conn->query("DELETE FROM department WHERE id=".$_GET['id']);
}
header("Location: dashboard.php");
exit;
?>
