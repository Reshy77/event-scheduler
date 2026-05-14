<?php
include 'admin_auth.php';
include '../db.php';

$id = intval($_GET['id']);

mysqli_query($conn,"UPDATE events SET status='pending' WHERE id=$id");

header("Location: manage_events.php");
exit();
?>