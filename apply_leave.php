<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Apply Leave</title>
</head>

<body>

<h2>Apply Leave</h2>

<form action="submit_leave.php" method="POST">

Employee:

<select name="employee_id" required>

<option value="">Select Employee</option>

<?php
$sql = "SELECT * FROM employees";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{
echo "<option value='".$row['id']."'>".$row['name']."</option>";
}
?>

</select>

<br><br>

Reason:
<input type="text" name="reason" required>

<br><br>

From Date:
<input type="date" name="from_date" required>

<br><br>

To Date:
<input type="date" name="to_date" required>

<br><br>

<button type="submit">Apply Leave</button>

</form>

</body>
</html>