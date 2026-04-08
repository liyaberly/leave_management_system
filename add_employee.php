<?php
include 'db_connect.php';

if(isset($_POST['submit']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$department=$_POST['department'];

mysqli_query($conn,"INSERT INTO employees(name,email,department)
VALUES('$name','$email','$department')");

echo "Employee added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Employee</title>
</head>

<body>

<h2>Add Employee</h2>

<form method="POST">

Name:
<input type="text" name="name" required>
<br><br>

Email:
<input type="text" name="email" required>
<br><br>

Department:
<input type="text" name="department" required>
<br><br>

<button type="submit" name="submit">Add Employee</button>

</form>

</body>
</html>