<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>My Leaves</title>

<style>

body{
font-family:Segoe UI;
background:#e6f4f3;
padding:30px;
}

h2{
color:#0f766e;
}

/* FORM BOX */
.form-box{
background:white;
padding:20px;
border-radius:10px;
width:300px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
margin-bottom:30px;
}

select,button{
width:100%;
padding:10px;
margin-top:10px;
border-radius:6px;
border:1px solid #ccc;
}

button{
background:#14b8a6;
color:white;
border:none;
cursor:pointer;
}

button:hover{
background:#0f766e;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
border-radius:10px;
overflow:hidden;
}

th,td{
padding:12px;
text-align:center;
}

th{
background:#0f766e;
color:white;
}

tr:nth-child(even){
background:#f2f2f2;
}

/* STATUS COLORS */
.pending{
color:#eab308;
font-weight:bold;
}

.approved{
color:#16a34a;
font-weight:bold;
}

.rejected{
color:#dc2626;
font-weight:bold;
}

</style>

</head>

<body>

<h2>My Leave Status</h2>

<div class="form-box">

<form method="GET">

Select Employee:

<select name="employee_id" required>

<option value="">Select</option>

<?php
$result=mysqli_query($conn,"SELECT * FROM employees");

while($row=mysqli_fetch_assoc($result))
{
echo "<option value='".$row['employee_id']."'>".$row['name']."</option>";
}
?>

</select>

<button type="submit">View Leaves</button>

</form>

</div>

<?php
if(isset($_GET['employee_id']))
{
$employee_id = $_GET['employee_id'];

$query = mysqli_query($conn,"
SELECT * FROM leaves 
WHERE employee_id='$employee_id'
");

echo "<table>";
echo "<tr>
<th>Reason</th>
<th>From</th>
<th>To</th>
<th>Status</th>
</tr>";

while($row=mysqli_fetch_assoc($query))
{
$status = strtolower($row['status']);

echo "<tr>";
echo "<td>".$row['reason']."</td>";
echo "<td>".$row['from_date']."</td>";
echo "<td>".$row['to_date']."</td>";
echo "<td class='$status'>".$row['status']."</td>";
echo "</tr>";
}

echo "</table>";
}
?>

</body>
</html>