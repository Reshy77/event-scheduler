<?php
session_start();
include '../db.php';

$message = ""; // initialize empty, nothing shows on first load

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Only allow admin accounts
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role='admin'");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // Check if user exists and password matches
    if($user && password_verify($password, $user['password'])){

        // Start admin session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = isset($user['full_name']) ? $user['full_name'] : $user['fullname'];
        $_SESSION['role'] = $user['role'];

        header("Location: admin_dashboard.php");
        exit();

    } else {
        // Wrong credentials
        $message = "Wrong email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; }
        .container {
            width: 350px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #198754;
            color: white;
            border: none;
            cursor: pointer;
        }
        .error {
            color: red;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin Login</h2>

    <!-- Display error message ONLY if login fails -->
    <?php 
    if (!empty($message)) {
        echo '<p class="error">' . $message . '</p>';
    }
    ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>