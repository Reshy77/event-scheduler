<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Events Planning System</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            background: #f0f9f4;
        }

        header {
            background: #198754;
            color: white;
            padding: 25px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 32px;
        }

        .hero {
            text-align: center;
            padding: 60px 20px;
        }

        .hero h2 {
            color: #145c32;
            font-size: 28px;
        }

        .hero p {
            width: 70%;
            margin: 20px auto;
            font-size: 18px;
            color: #333;
            line-height: 1.6;
        }

        .buttons {
            margin-top: 30px;
        }

        button {
            padding: 12px 25px;
            margin: 10px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .register-btn {
            background-color: #28a745;
            color: white;
        }

        .register-btn:hover {
            background-color: #218838;
        }

        .login-btn {
            background-color: #145c32;
            color: white;
        }

        .login-btn:hover {
            background-color: #0b2e13;
        }

        footer {
            background: #198754;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 60px;
        }
    </style>
</head>

<body>

<header>
    <h1>Smart Events Planning System</h1>
</header>

<div class="hero">
    <h2>Plan. Organize. Manage Events Smartly.</h2>

    <p>
        The Smart Events Planning System is a web-based application designed to help users 
        create, organize, and manage events efficiently.
    </p>

    <div class="buttons">

        <?php if(isset($_SESSION['user_id'])) { ?>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){ ?>

<hr>
<h3>Admin Panel</h3>

<a href="admin/admin_dashboard.php">
    <button style="background:#dc3545;color:white;">Admin Dashboard</button>
</a>

<a href="admin/manage_events.php">
    <button style="background:#198754;color:white;">Manage Events</button>
</a>

<a href="admin/manage_users.php">
    <button style="background:#0d6efd;color:white;">Manage Users</button>
</a>

<?php } ?>

            <p style="color:#145c32; font-weight:bold;">
                Welcome, <?php echo $_SESSION['full_name']; ?> 👋
            </p>

            <a href="dashboard.php">
                <button class="register-btn">Go to Dashboard</button>
            </a>

            <a href="logout.php">
                <button class="login-btn">Logout</button>
            </a>

        <?php } else { ?>

            <a href="register.php">
                <button class="register-btn">Register</button>
            </a>

            <a href="login.php">
                <button class="login-btn">Login</button>
            </a>

        <?php } ?>

    </div>
</div>

<footer>
    © <?php echo date("Y"); ?> Smart Events Planning System | Diploma Project
</footer>

</body>
</html>
<footer style="background:#222; color:white; padding:20px; text-align:center;">


    <a href="admin/admin_dashboard.php">Admin Login</a>
    </a>

</footer>
