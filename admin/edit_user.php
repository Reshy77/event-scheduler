<?php
include 'admin_auth.php';
include '../db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE user_id=$id");
$user = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$name = $_POST['full_name'];
$email = $_POST['email'];

mysqli_query($conn,"UPDATE users 
SET full_name='$name', email='$email' 
WHERE user_id=$id");

header("Location: manage_users.php");
exit();
}
?>

<h2>Edit User</h2>

<form method="POST">

Name:<br>
<input type="text" name="full_name" value="<?php echo $user['full_name']; ?>"><br><br>

Email:<br>
<input type="email" name="email" value="<?php echo $user['email']; ?>"><br><br>

<button name="update">Update</button>

</form>