<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "leave_db";

$conn = mysqli_connect("localhost","root","","leave_db",3307);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>