<?php
error_reporting(0);
include 'db_connect.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'employee';

/* ADD EMPLOYEE */
if(isset($_POST['add_employee'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $department=$_POST['department'];

    mysqli_query($conn,"INSERT INTO employees(name,email,department) 
    VALUES('$name','$email','$department')");
}

/* APPLY LEAVE */
if(isset($_POST['apply_leave'])){
    $employee_id=$_POST['employee_id'];
    $reason=$_POST['reason'];
    $from=$_POST['from_date'];
    $to=$_POST['to_date'];

    mysqli_query($conn,"INSERT INTO leaves(employee_id,reason,from_date,to_date,status)
    VALUES('$employee_id','$reason','$from','$to','Pending')");
}

/* APPROVE */
if(isset($_GET['approve'])){
    $id=$_GET['approve'];
    mysqli_query($conn,"UPDATE leaves SET status='Approved' WHERE ID='$id'");
    header("Location:index.php?page=view");
    exit();
}

/* REJECT */
if(isset($_GET['reject'])){
    $id=$_GET['reject'];
    mysqli_query($conn,"UPDATE leaves SET status='Rejected' WHERE ID='$id'");
    header("Location:index.php?page=view");
    exit();
}

/* DELETE */
if(isset($_GET['delete'])){
    $id=$_GET['delete'];

    $check=mysqli_query($conn,"SELECT status FROM leaves WHERE ID='$id'");
    $row=mysqli_fetch_assoc($check);

    if($row['status']=="Pending"){
        mysqli_query($conn,"DELETE FROM leaves WHERE ID='$id'");
    }

    header("Location:index.php?page=my");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Leave System</title>

<style>
body{margin:0;font-family:Segoe UI;background:#e6f4f3;}
.sidebar{width:220px;height:100vh;background:#0f766e;position:fixed;color:white;padding-top:30px;}
.sidebar a{display:block;color:white;padding:15px;text-decoration:none;}
.sidebar a:hover{background:#14b8a6;}
.content{margin-left:220px;padding:40px;}
.card{background:white;padding:20px;border-radius:10px;width:400px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
input,select{width:100%;padding:10px;margin:10px 0;border-radius:6px;border:1px solid #ccc;}
button{background:#14b8a6;color:white;border:none;padding:10px;border-radius:6px;cursor:pointer;}
table{width:100%;border-collapse:collapse;margin-top:20px;background:white;}
th,td{padding:10px;text-align:center;}
th{background:#0f766e;color:white;}
.pending{color:orange;font-weight:bold;}
.approved{color:green;font-weight:bold;}
.rejected{color:red;font-weight:bold;}
.delete-btn{color:red;text-decoration:none;cursor:pointer;}
.disabled-btn{color:gray;pointer-events:none;}
</style>
</head>

<body>

<div class="sidebar">
<h2 style="text-align:center;">Leave Management System</h2>
<a href="?page=employee">Add Employee</a>
<a href="?page=leave">Apply Leave</a>
<a href="?page=view">Admin Panel</a>
<a href="?page=my">My Leaves</a>
</div>

<div class="content">

<?php if($page=="employee"){ ?>
<div class="card">
<h3>Add Employee</h3>
<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="department" placeholder="Department" required>
<button name="add_employee">Add</button>
</form>
</div>
<?php } ?>

<?php if($page=="leave"){ ?>
<div class="card">
<h3>Apply Leave</h3>
<form method="POST">

<select name="employee_id" required>
<option value="">Select Employee</option>
<?php
$res=mysqli_query($conn,"SELECT * FROM employees");
while($row=mysqli_fetch_assoc($res)){
echo "<option value='".$row['employee_id']."'>".$row['name']." (".$row['department'].")</option>";
}
?>
</select>

<input type="text" name="reason" placeholder="Reason" required>
<input type="date" name="from_date" required>
<input type="date" name="to_date" required>

<button name="apply_leave">Apply</button>
</form>
</div>
<?php } ?>

<?php if($page=="view"){ ?>
<h2>Admin Panel</h2>
<h3>All Leave Requests</h3>

<table>
<tr>
<th>Employee</th><th>Department</th><th>Reason</th><th>From</th><th>To</th><th>Status</th><th>Action</th>
</tr>

<?php
$res=mysqli_query($conn,"SELECT leaves.*, employees.name, employees.department 
FROM leaves 
JOIN employees ON leaves.employee_id = employees.employee_id");

while($row=mysqli_fetch_assoc($res)){
$status=strtolower($row['status']);
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['reason']; ?></td>
<td><?php echo $row['from_date']; ?></td>
<td><?php echo $row['to_date']; ?></td>

<td class="<?php echo $status; ?>"><?php echo $row['status']; ?></td>

<td>
<?php if($row['status']=="Pending"){ ?>
<a href="?page=view&approve=<?php echo $row['ID']; ?>">Approve</a> |
<a href="?page=view&reject=<?php echo $row['ID']; ?>">Reject</a>
<?php } else { echo "-"; } ?>
</td>

</tr>

<?php } ?>
</table>
<?php } ?>

<?php if($page=="my"){ ?>
<h2>Employee Panel</h2>
<h3>My Leaves</h3>

<form method="GET">
<input type="hidden" name="page" value="my">

<select name="employee_id" required>
<option value="">Select</option>
<?php
$res=mysqli_query($conn,"SELECT * FROM employees");
while($row=mysqli_fetch_assoc($res)){
echo "<option value='".$row['employee_id']."'>".$row['name']."</option>";
}
?>
</select>

<button>View</button>
</form>

<?php
if(isset($_GET['employee_id'])){
$id=$_GET['employee_id'];

$res=mysqli_query($conn,"SELECT * FROM leaves WHERE employee_id='$id'");

echo "<table>
<tr><th>Reason</th><th>From</th><th>To</th><th>Status</th><th>Action</th></tr>";

while($row=mysqli_fetch_assoc($res)){
$status=strtolower($row['status']);

echo "<tr>
<td>".$row['reason']."</td>
<td>".$row['from_date']."</td>
<td>".$row['to_date']."</td>
<td class='$status'>".$row['status']."</td>
<td>";

if($row['status']=="Pending"){
    echo "<a class='delete-btn' href='?page=my&delete=".$row['ID']."' 
    onclick=\"return confirm('Are you sure?');\">Delete</a>";
}else{
    echo "<span class='disabled-btn'>Delete</span>";
}

echo "</td></tr>";
}

echo "</table>";
}
?>
<?php } ?>

</div>

</body>
</html>