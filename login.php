<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Fetch user by email
    $stmt = $conn->prepare("SELECT user_id, full_name, email, password, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if($user && password_verify($password, $user['password'])){
        // Correct password – start session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin'){
    header("Location: admin_dashboard.php");
} else {
    header("Location: dashboard.php");
}
exit();
    } else {
        $message = "Wrong email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body{font-family:Arial;background:#f4f6f8;}
.container{width:400px;margin:50px auto;background:white;padding:30px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
input{width:100%;padding:10px;margin:10px 0;}
button{width:100%;padding:10px;background:#3498db;color:white;border:none;cursor:pointer;}
.message{color:red;margin-bottom:15px;}
</style>
</head>
<body>

<div class="container">
<h2>Login</h2>
<p class="message"><?php echo $message; ?></p>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
<br>
<a href="register.php">Don't have an account? Register</a>
</div>

</body>
</html>
