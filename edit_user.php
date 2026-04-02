<?php

include "config/db.php";

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$row=mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>
<title>Edit User</title>
</head>

<body>

<h2>Edit User</h2>

<form action="update_user.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="fullname" value="<?php echo $row['fullname']; ?>"><br><br>

<input type="text" name="username" value="<?php echo $row['username']; ?>"><br><br>

<input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

<select name="branch">

<option><?php echo $row['branch']; ?></option>
<option>Binangonan Highway</option>
<option>Sumulong Highway</option>
<option>Shell Marcos</option>

</select>

<br><br>

<button type="submit">Update</button>

</form>

</body>
</html>