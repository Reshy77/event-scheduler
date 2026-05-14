<?php
session_start();
include 'db.php'; // Make sure db.php connects to your database

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Handle Delete Request
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    
    $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    if($stmt->execute()){
        $message = "Event deleted successfully!";
        $message_class = "success";
    } else {
        $message = "Error deleting event.";
        $message_class = "error";
    }
    $stmt->close();
}

// Fetch All Events
$result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Delete Event Dashboard</title>
<style>
body{
    font-family: Arial;
    background: #f4f6f8;
}
.container{
    width: 90%;
    margin: 40px auto;
}
h2{
    margin-bottom: 20px;
}
.card{
    background: white;
    padding: 20px;
    margin-bottom: 15px;
    border-radius: 8px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
}
.card h4{
    margin: 0 0 10px 0;
}
.card p{
    margin: 5px 0;
}
a.button{
    display: inline-block;
    text-decoration: none;
    color: white;
    padding: 8px 12px;
    border-radius: 5px;
    margin-right: 5px;
    margin-top: 5px;
}
a.edit{background: #f39c12;}
a.delete{background: #e74c3c;}
a.view{background: #3498db;}
.success{color: green; font-weight:bold;}
.error{color: red; font-weight:bold;}
</style>
<script>
// Confirm deletion
function confirmDelete(eventName){
    return confirm("Are you sure you want to delete the event: " + eventName + "?");
}
</script>
</head>
<body>

<div class="container">
<h2>Events Dashboard</h2>

<?php if(isset($message)): ?>
<p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
<?php endif; ?>

<?php if($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="card">
        <h4><?php echo htmlspecialchars($row['event_name']); ?></h4>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($row['description']); ?></p>
        <p><strong>Date:</strong> <?php echo $row['event_date']; ?></p>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>

        <a href="edit_event.php?id=<?php echo $row['id']; ?>" class="button edit">Edit</a>

        <a href="dashboard.php?delete_id=<?php echo $row['id']; ?>" 
           class="button delete"
           onclick="return confirmDelete('<?php echo addslashes($row['event_name']); ?>');">
           Delete
        </a>

        <a href="view_event.php?id=<?php echo $row['id']; ?>" class="button view">View</a>
    </div>
    <?php endwhile; ?>
<?php else: ?>
<p>No events found.</p>
<?php endif; ?>

</div>

</body>
</html>
