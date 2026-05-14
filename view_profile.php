<?php
session_start();
include 'db.php';

// Make sure user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Fetch user info from database
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT full_name, email, role FROM users WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.container {
    background: white;
    padding: 40px;
    border-radius: 10px;
    width: 400px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    text-align: center;
}
h2 {
    color: #2c3e50;
    margin-bottom: 20px;
}
.profile-info {
    text-align: left;
    margin-top: 20px;
}
.profile-info p {
    margin: 10px 0;
    font-size: 16px;
}
a.button {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: background 0.3s;
}
a.button:hover {
    background: #2980b9;
}
</style>
</head>
<body>

<div class="container">
    <h2>My Profile</h2>

    <div class="profile-info">
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
    </div>

    <a href="dashboard.php" class="button">Back to Dashboard</a>
</div>

</body>
</html>
