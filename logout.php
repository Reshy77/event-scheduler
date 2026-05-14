<?php
session_start();

// Step 1: Check if user clicked "Yes" to logout
if(isset($_POST['confirm_logout'])){
    // Destroy session
    session_unset();
    session_destroy();
    $logged_out = true; // flag to show success message
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Logout</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: white;
    padding: 40px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
h2 {
    color: #2c3e50;
    margin-bottom: 20px;
}
p {
    margin-bottom: 30px;
    font-size: 16px;
}
form button, a.button {
    padding: 12px 25px;
    margin: 5px;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
    color: white;
    transition: background 0.3s;
}
form button.logout {
    background: #e74c3c;
}
form button.logout:hover {
    background: #c0392b;
}
a.button {
    background: #3498db;
}
a.button:hover {
    background: #2980b9;
}
.success {
    color: #27ae60;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="container">

<?php if(isset($logged_out) && $logged_out): ?>
    <h2 class="success">Logged Out Successfully!</h2>
    <p>You have been securely logged out.</p>
    <a href="login.php" class="button">Go to Login</a>

<?php else: ?>
    <h2>Are you sure you want to log out?</h2>
    <form method="POST">
        <button type="submit" name="confirm_logout" class="logout">Yes, Log Me Out</button>
        <a href="dashboard.php" class="button">Cancel</a>
    </form>
<?php endif; ?>

</div>

</body>
</html>
