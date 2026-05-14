<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";
$message_class = "";

// Check if ID is provided
if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch existing event
$stmt = $conn->prepare("SELECT event_name, description, event_date, location FROM events WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: dashboard.php");
    exit();
}

$event = $result->fetch_assoc();
$stmt->close();


// Handle Update
if(isset($_POST['update'])){

    $event_name  = $_POST['event_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $event_date  = $_POST['event_date'] ?? '';
    $location    = $_POST['location'] ?? '';

    $today = date("Y-m-d");

    if($event_date < $today){
        $message = "Error: You cannot set event date in the past!";
        $message_class = "error";
    } else {

        $stmt = $conn->prepare("UPDATE events SET event_name=?, description=?, event_date=?, location=? WHERE id=?");
        $stmt->bind_param("ssssi", $event_name, $description, $event_date, $location, $id);

        if($stmt->execute()){
            $message = "Event Updated Successfully!";
            $message_class = "success";

            // Refresh event data after update
            $event['event_name']  = $event_name;
            $event['description'] = $description;
            $event['event_date']  = $event_date;
            $event['location']    = $location;

        } else {
            $message = "Error updating event.";
            $message_class = "error";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Event</title>
<style>
body{
    font-family:Arial;
    background:#f4f6f8;
}
.container{
    width:400px;
    margin:50px auto;
    background:white;
    padding:20px;
    border-radius:5px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}
input, textarea{
    width:100%;
    padding:10px;
    margin:10px 0;
}
button{
    padding:10px;
    background:#27ae60;
    color:white;
    border:none;
    width:100%;
    cursor:pointer;
}
button:hover{
    background:#219150;
}
.success{
    color:green;
}
.error{
    color:red;
}
</style>
</head>
<body>

<div class="container">
<h2>Edit Event</h2>

<?php if($message != ""): ?>
<p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">

<input type="text" name="event_name"
value="<?php echo htmlspecialchars($event['event_name']); ?>"
required>

<textarea name="description" required><?php
echo htmlspecialchars($event['description']);
?></textarea>

<input type="date" name="event_date"
value="<?php echo $event['event_date']; ?>"
min="<?php echo date('Y-m-d'); ?>"
required>

<input type="text" name="location"
value="<?php echo htmlspecialchars($event['location']); ?>"
required>

<button type="submit" name="update">Update Event</button>

</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
