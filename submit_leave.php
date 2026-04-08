<?php
include 'db_connect.php';

$employee_id = $_POST['employee_id'];
$reason = $_POST['reason'];
$from = $_POST['from_date'];
$to = $_POST['to_date'];

$sql = "INSERT INTO leaves (employee_id, reason, from_date, to_date, status)
VALUES ('$employee_id','$reason','$from','$to','Pending')";

mysqli_query($conn,$sql);

echo "Leave applied successfully!";
?>