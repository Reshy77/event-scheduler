<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'admin_auth.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f8;
    text-align:center;
}

.container{
    margin-top:60px;
}

button{
    padding:12px 25px;
    margin:10px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

.events{background:#198754;color:white;}
.users{background:#0d6efd;color:white;}
.logout{background:#dc3545;color:white;}
</style>
</head>

<body>

<div class="container">

<h2>Admin Dashboard</h2>
<p>Welcome Admin</p>

<hr>

<a href="manage_events.php">
<button class="events">Manage Events</button>
</a>

<br>

<a href="manage_users.php">
<button class="users">Manage Users</button>
</a>

<br>

<a href="admin_logout.php" onclick="return confirm('Are you sure you want to log out?');">
<button class="logout">Logout</button>
</a>

</div>

</body>
</html>