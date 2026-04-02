<?php
require_once 'config.php';

$message = "";

if(isset($_POST['register'])){
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE username='$user'");

    if($check->num_rows > 0){
        $message = "Username already exists!";
    } else {
        $conn->query("INSERT INTO users(username,password) VALUES('$user','$pass')");
        $message = "Account Created! You can now login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>


</head>

<body>

<div class="background"></div>

<div class="login-container">

<div class="login-box">

<h2>Create Account</h2>

<?php if($message != ""){ ?>
<p style="color:lightgreen; text-align:center;"><?php echo $message; ?></p>
<?php } ?>

<form method="POST">

<label>Username</label>
<input type="text" name="username" placeholder="Enter your username" required>

<label>Password</label>

<div class="password-box">
<input type="password" name="password" id="password" placeholder="Enter your password" required>
<i class="fa fa-eye" onclick="togglePassword()"></i>

<select name="branch" required>
<option value="">Select Store Branch</option>
<option value="Binangonan Highway">Binangonan Highway</option>
<option value="Sumulong Highway">Sumulong Highway</option>
<option value="Shell Marcos">Shell Marcos</option>
</select>
</div>

<button name="register">Register</button>

<div class="footer">
    <p>Already have an account? <a href="login.php">Login</a></p>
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
input, select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    background:gainsboro;
    border-radius:10px;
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

/* FOOTER */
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
</style>

<script>
function togglePassword(){
    var pass = document.getElementById("password");
    pass.type = (pass.type === "password") ? "text" : "password";
}
</script>

</body>
</html>