<?php
include 'admin_auth.php';
include '../db.php';

$result = mysqli_query($conn,"SELECT * FROM users WHERE role='user'");
?>

<h2>Manage Users</h2>

<table border="1" cellpadding="10">
<tr>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['email']; ?></td>

<td>
<a href="edit_user.php?id=<?php echo $row['user_id']; ?>">Edit</a> |
<a href="delete_user.php?id=<?php echo $row['user_id']; ?>" 
onclick="return confirm('Delete this user?');">Delete</a>
</td>

</tr>

<?php } ?>

</table>