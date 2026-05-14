<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['create'])){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $service_type = $_POST['service_type'] ?? '';
    $location = $_POST['location'] ?? '';
    $status = $_POST['status'] ?? 'Active';

    $stmt = $conn->prepare("INSERT INTO vendors (name, email, phone, service_type, location, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $phone, $service_type, $location, $status);

    if($stmt->execute()){
        $message = "Vendor added successfully!";
    } else {
        $message = "Error adding vendor.";
    }
    $stmt->close();
}
?>