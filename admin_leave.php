<?php
include 'db_connect.php';

$result=mysqli_query($conn,"SELECT * FROM leave_requests");
?>

<h2>Leave Requests (Admin Panel)</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Reason</th>
<th>From</th>
<th>To</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['reason']; ?></td>
<td><?php echo $row['from_date']; ?></td>
<td><?php echo $row['to_date']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>
<a href="approve_leave.php?id=<?php echo $row['id']; ?>">Approve</a>

<a href="reject_leave.php?id=<?php echo $row['id']; ?>">Reject</a>
</td>

</tr>

<?php
}
?>

</table>