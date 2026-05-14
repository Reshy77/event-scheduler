<?php
include 'admin_auth.php';
include '../db.php';

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM users WHERE user_id=$id");

header("Location: manage_users.php");
exit();
?>