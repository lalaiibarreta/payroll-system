<?php
require_once 'config.php';

$error = "";

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$user'");

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();

        if(password_verify($pass, $row['password'])){
            $_SESSION['user'] = $user;

            if(isset($_POST['remember'])){
                setcookie("user",$user,time()+86400*30);
            }

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>


</head>

<body>

<div class="background"></div>

<div class="login-container">

<div class="login-box">

<h2>Sign in</h2>

<form method="POST">

<label>Username</label>
<input type="text" name="username" placeholder="Enter your username" required>

<label>Password</label>

<div class="password-box">
<input type="password" name="password" id="password" placeholder="Enter your password" required>
<i class="fa fa-eye" onclick="togglePassword()"></i>
</div>

<!-- FIXED CHECKBOX ALIGNMENT -->
<div class="remember">
    <label class="checkbox">
        <input type="checkbox" name="remember"> Remember Me
    </label>
</div>

<button name="login">Sign in</button>

<?php if(!empty($error)): ?>
    <p class="error-msg"><?php echo $error; ?></p>
<?php endif; ?>

<!-- LINKS -->
<div class="footer">
    <p><a href="forgot.php">Forgot Password?</a></p>
    <p>Don't have an account? <a href="register.php">Create Account</a></p>
</div>

</form>

</div>

</div>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#1b1f24;
overflow:hidden;
}

/* BACKGROUND DESIGN */
.background{
position:absolute;
width:100%;
height:100%;
background:linear-gradient(160deg,#c7ccd4 40%, #7c8ca5 40%);
z-index:-1;
}

/* LOGIN CONTAINER */
.login-container{
text-align:center;
}

/* LOGIN BOX */
.login-box{
width:350px;
background:#22272e;
padding:35px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.5);
color:white;
}

.login-box h2{
margin-bottom:20px;
}

/* INPUT */
label{
display:block;
text-align:left;
margin-top:10px;
margin-bottom:5px;
font-size:14px;
}

input{
width:100%;
padding:10px;
border:1px solid #444;
border-radius:6px;
background:#2c323a;
color:white;
}

/* PASSWORD */
.password-box{
position:relative;
}

.password-box i{
position:absolute;
right:10px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
color:#aaa;
}

/* REMEMBER (FIXED ALIGNMENT) */
.remember{
margin-top:10px;
text-align:left;
}

.checkbox{
display:flex;
align-items:center;
gap:8px;
font-size:14px;
}

.checkbox input{
width:auto;
}

/* BUTTON */
button{
margin-top:20px;
width:100%;
padding:10px;
border:none;
border-radius:6px;
background:#3b6cc3;
color:white;
font-size:15px;
cursor:pointer;
}

button:hover{
background:#2e5cad;
}

/* FOOTER LINKS */
.footer{
margin-top:15px;
font-size:13px;
}

.footer a{
color:#9bbcff;
text-decoration:none;
}

.footer a:hover{
text-decoration:underline;
}
.error-msg{
    color: #ff4d4d;
    text-align: center;
    margin-top: 10px;
    font-size: 14px;
}
</style>

<!-- SHOW/HIDE PASSWORD -->
<script>
function togglePassword(){
    var pass = document.getElementById("password");
    pass.type = (pass.type === "password") ? "text" : "password";
}
</script>

</body>
</html>