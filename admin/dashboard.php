<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Fetch all events
$result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body{font-family:Arial;background:#f4f6f8;}
.container{width:90%;margin:40px auto;}
.card{background:white;padding:20px;margin-bottom:20px;border-radius:8px;}
a{
    display:inline-block;
    margin:5px 5px 0 0;
    text-decoration:none;
    color:white;
    padding:8px 12px;
    border-radius:5px;
}
.create{background:#2ecc71;}
.edit{background:#f39c12;}
.delete{background:#e74c3c;}
.view{background:#3498db;}
.report{background:#9b59b6;}
.logout{background:#34495e;}
</style>
</head>
<body>

<div class="container">

<div class="card">
<h2>Welcome <?php echo $_SESSION['full_name']; ?></h2>
<p>Role: <?php echo $_SESSION['role']; ?></p>

<!-- Dashboard actions -->
<a href="create_event.php" class="create">Create Event</a>
<a href="view_events.php" class="view">View All Events</a>
<a href="report.php" class="report">Generate Report</a>
<a href="view_profile.php" class="button view">My Profile</a>
<a href="logout.php" class="logout">Logout</a>
</div>

<h3>All Events</h3>

<?php while($row = $result->fetch_assoc()): ?>

<div class="card">
<h4><?php echo htmlspecialchars($row['event_name']); ?></h4>
<p><strong>Description:</strong> <?php echo htmlspecialchars($row['description']); ?></p>
<p><strong>Date:</strong> <?php echo $row['event_date']; ?></p>
<p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>

<!-- Event actions -->
<a href="edit_event.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
<a href="delete_event.php?delete_id=<?php echo $row['id']; ?>" class="delete"
   onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
<a href="view_event.php?id=<?php echo $row['id']; ?>" class="view">View</a>
</div>

<?php endwhile; ?>

</div>

</body>
</html>
