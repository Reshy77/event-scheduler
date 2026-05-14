<?php
include 'admin_auth.php';
include '../db.php';

$result = $conn->query("SELECT * FROM events");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Events</title>
<style>
body{
    font-family:Arial;
    background:#f4f6f8;
    padding:30px;
}
table{
    width:100%;
    background:white;
    border-collapse:collapse;
}
th, td{
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}
th{
    background:#198754;
    color:white;
}
a{
    text-decoration:none;
    padding:5px 10px;
    border-radius:4px;
    color:white;
}
.approve{background:#198754;}
.decline{background:#dc3545;}
.pending{background:#3498db;}
</style>
</head>

<body>

<h2>Manage Events</h2>

<table>
<tr>
<th>Title</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['event_name']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<a class="approve" href="approve_event.php?id=<?php echo $row['id']; ?>">Approve</a>
<a class="decline" href="decline_event.php?id=<?php echo $row['id']; ?>">Decline</a>
<a class="pending" href="pending_event.php?id=<?php echo $row['id']; ?>">pending</a>
</td>
</tr>

<?php } ?>

</table>

<br>
<a href="admin_dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>