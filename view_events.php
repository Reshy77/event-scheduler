<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$result=$conn->query("SELECT * FROM events");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Events</title>
<style>
body{font-family:Arial;background:#f4f6f8;}
table{width:80%;margin:40px auto;border-collapse:collapse;background:white;}
th,td{padding:12px;border:1px solid #ddd;text-align:center;}
th{background:#3498db;color:white;}
a{color:red;text-decoration:none;}
</style>
</head>
<body>

<h2 style="text-align:center;">All Events</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Date</th>
<th>Location</th>
<th>status</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['event_name']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['location']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<a href="delete_event.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this event?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

<div style="text-align:center;">
<a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
