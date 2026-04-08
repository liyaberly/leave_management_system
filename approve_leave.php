<?php
include 'db_connect.php';

$id=$_GET['id'];

mysqli_query($conn,"UPDATE leave_requests SET status='Approved' WHERE id=$id");

header("Location:admin_leave.php");
?>