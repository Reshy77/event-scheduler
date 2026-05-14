<?php
session_start();
include 'db.php'; // Your database connection

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Fetch total events
$total_events = $conn->query("SELECT COUNT(*) AS total FROM events")->fetch_assoc()['total'];

// Fetch counts based on admin-defined status
$upcoming_events = $conn->query("SELECT COUNT(*) AS upcoming FROM events WHERE status='Upcoming'")->fetch_assoc()['upcoming'];
$past_events     = $conn->query("SELECT COUNT(*) AS past FROM events WHERE status='Past'")->fetch_assoc()['past'];
$completed_events= $conn->query("SELECT COUNT(*) AS completed FROM events WHERE status='Completed'")->fetch_assoc()['completed'];
$cancelled_events= $conn->query("SELECT COUNT(*) AS cancelled FROM events WHERE status='Cancelled'")->fetch_assoc()['cancelled'];

// Fetch all events for detailed table
$all_events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Event Report</title>
<style>
body{
    font-family: Arial;
    background: #f4f6f8;
    margin: 0;
    padding: 0;
}
.container{
    width: 90%;
    margin: 40px auto;
}
h2{
    margin-bottom: 20px;
}
.summary{
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    display: flex;
    justify-content: space-around;
    margin-bottom: 30px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
.summary div{
    text-align: center;
}
.summary div h3{
    margin: 5px 0;
}
table{
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
table th, table td{
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}
table th{
    background: #3498db;
    color: #fff;
}
a.back{
    display: inline-block;
    margin-top: 20px;
    padding: 8px 15px;
    text-decoration: none;
    color: #fff;
    background: #2ecc71;
    border-radius: 5px;
}

/* Status Colors */
.upcoming   { color: #27ae60; font-weight:bold; }
.past       { color: #e74c3c; font-weight:bold; }
.completed  { color: #2980b9; font-weight:bold; }
.cancelled  { color: #95a5a6; font-weight:bold; }
</style>
</head>
<body>

<div class="container">

<h2>Event Report</h2>

<!-- Summary -->
<div class="summary">
    <div>
        <h3>Total Events</h3>
        <p><?php echo $total_events; ?></p>
    </div>
    <div>
        <h3>Upcoming</h3>
        <p class="upcoming"><?php echo $upcoming_events; ?></p>
    </div>
    <div>
        <h3>Past</h3>
        <p class="past"><?php echo $past_events; ?></p>
    </div>
    <div>
        <h3>Completed</h3>
        <p class="completed"><?php echo $completed_events; ?></p>
    </div>
    <div>
        <h3>Cancelled</h3>
        <p class="cancelled"><?php echo $cancelled_events; ?></p>
    </div>
</div>

<!-- Detailed Table -->
<table>
    <tr>
        <th>#</th>
        <th>Event Name</th>
        <th>Description</th>
        <th>Date</th>
        <th>Location</th>
        <th>Status</th>
    </tr>

    <?php
    $counter = 1;
    while($row = $all_events->fetch_assoc()):
        $status = $row['status']; // Use admin-defined status
    ?>
    <tr>
        <td><?php echo $counter++; ?></td>
        <td><?php echo htmlspecialchars($row['event_name']); ?></td>
        <td><?php echo htmlspecialchars($row['description']); ?></td>
        <td><?php echo $row['event_date']; ?></td>
        <td><?php echo htmlspecialchars($row['location']); ?></td>
        <td class="<?php echo strtolower($status); ?>"><?php echo htmlspecialchars($status); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<a href="dashboard.php" class="back">Back to Dashboard</a>

</div>

</body>
</html>