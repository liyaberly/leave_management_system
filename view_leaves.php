<?php
error_reporting(0);
include 'db_connect.php';

/* APPROVE */
if(isset($_GET['approve']))
{
$id = $_GET['approve'];
mysqli_query($conn,"UPDATE leaves SET status='Approved' WHERE id=$id");
header("Location:view_leaves.php");
exit();
}

/* REJECT */
if(isset($_GET['reject']))
{
$id = $_GET['reject'];
mysqli_query($conn,"UPDATE leaves SET status='Rejected' WHERE id=$id");
header("Location:view_leaves.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Leaves</title>

<style>

body{
font-family:Segoe UI;
background:#e6f4f3;
padding:30px;
}

h2{
color:#0f766e;
}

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

button{
padding:6px 10px;
border:none;
border-radius:5px;
cursor:pointer;
color:white;
}

.approve{
background:#16a34a;
}

.reject{
background:#dc2626;
}

</style>

</head>

<body>

<h2>Leave Requests</h2>

<table>

<tr>
<th>Employee</th>
<th>Reason</th>
<th>From</th>
<th>To</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT leaves.*, employees.name 
FROM leaves 
JOIN employees ON leaves.employee_id = employees.employee_id");

while($row = mysqli_fetch_assoc($result))
{
$status = strtolower($row['status']);
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['reason']; ?></td>
<td><?php echo $row['from_date']; ?></td>
<td><?php echo $row['to_date']; ?></td>

<td class="<?php echo $status; ?>">
<?php echo $row['status']; ?>
</td>

<td>

<?php if($row['status']=="Pending"){ ?>

<a href="?approve=<?php echo $row['id']; ?>">
<button class="approve">Approve</button>
</a>

<a href="?reject=<?php echo $row['id']; ?>">
<button class="reject">Reject</button>
</a>

<?php } else { ?>
—
<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>