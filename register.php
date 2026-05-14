<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['register'])){
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = "user"; // default role

    // Check if email already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $message = "This email is already registered!";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
       $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $role);

        if($stmt->execute()){
            $message = "Registration successful! You can now <a href='login.php'>login</a>.";
        } else {
            $message = "Error registering user. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
body{font-family:Arial;background:#f4f6f8;}
.container{width:400px;margin:50px auto;background:white;padding:30px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
input{width:100%;padding:10px;margin:10px 0;}
button{width:100%;padding:10px;background:#2ecc71;color:white;border:none;cursor:pointer;}
.message{color:red;margin-bottom:15px;}
.message a{color:#3498db;text-decoration:none;}
.message a:hover{text-decoration:underline;}
</style>
</head>
<body>

<div class="container">
<h2>Register</h2>
<p class="message"><?php echo $message; ?></p>
<form method="POST">
<input type="text" name="full_name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>
<br>
<a href="login.php">Already have an account? Login</a>
</div>

</body>
</html>
