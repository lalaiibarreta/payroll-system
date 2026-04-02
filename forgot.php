<?php
require_once 'config.php';

if(isset($_POST['reset'])){
    $user = $_POST['username'];
    $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE username='$user'");

    if($check->num_rows > 0){
        $conn->query("UPDATE users SET password='$newpass' WHERE username='$user'");
        echo "Password updated! <a href='login.php'>Login</a>";
    } else {
        echo "User not found!";
    }
}
?>

<form method="POST">
<h2>Reset Password</h2>

<input name="username" placeholder="Username" required>
<input type="password" name="new_password" placeholder="New Password" required>

<button name="reset">Reset</button>
</form>