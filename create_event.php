<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";
$message_class = "";

if(isset($_POST['create'])) {

    // Safely collect form data
    $event_name  = $_POST['event_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $event_date  = $_POST['event_date'] ?? '';
    $location    = $_POST['location'] ?? '';
    $status      = $_POST['status'] ?? '';

    $today = date("Y-m-d");

    // Validate date
    if($event_date < $today){
        $message = "Error: You cannot create an event in the past!";
        $message_class = "error";
    } else {

        // Corrected SQL: 5 placeholders for 5 columns
        $stmt = $conn->prepare("INSERT INTO events (event_name, description, event_date, location, status) VALUES (?, ?, ?, ?, ?)");

        if($stmt){
            // Corrected bind_param: 5 's' types
            $stmt->bind_param("sssss", $event_name, $description, $event_date, $location, $status);

            if($stmt->execute()){
                $message = "Event Created Successfully!";
                $message_class = "success";
            } else {
                $message = "Error creating event.";
                $message_class = "error";
            }

            $stmt->close();
        } else {
            $message = "Database error.";
            $message_class = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Event</title>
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
    background:#3498db;
    color:white;
    border:none;
    width:100%;
    cursor:pointer;
}
button:hover{
    background:#2980b9;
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
<h2>Create Event</h2>

<?php if($message != ""): ?>
<p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">

<input type="text" name="event_name" placeholder="Event Name" required>

<textarea name="description" placeholder="Event Description" required></textarea>

<input type="date" name="event_date" min="<?php echo date('Y-m-d'); ?>" required>

<input type="text" name="location" placeholder="Location" required>

<input type="text" name="status" placeholder="status" required>

<button type="submit" name="create">Create Event</button>

</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>