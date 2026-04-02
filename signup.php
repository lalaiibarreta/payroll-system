<!DOCTYPE html>
<html>
<head>
<title>Sign Up</title>

<style>

body{
    font-family: Arial;
    background:#f2f2f2;
}

.container{
    width:400px;
    margin:80px auto;
    background:white;
    padding:40px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:30px;
}

input, select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    background:#eee;
    border-radius:20px;
}

button{
    width:100%;
    padding:12px;
    background:#ff4b6e;
    color:white;
    border:none;
    border-radius:20px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#ff2e55;
}

.login-link{
    text-align:center;
    margin-top:15px;
}

</style>

</head>

<body>

<div class="container">

<h2>Create Account</h2>

<form action="register.php" method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<select name="branch" required>
<option value="">Select Store Branch</option>
<option value="Binangonan Highway">Binangonan Highway</option>
<option value="Sumulong Highway">Sumulong Highway</option>
<option value="Shell Marcos">Shell Marcos</option>
</select>

<button type="submit">Sign Up</button>

<div class="login-link">
Already have an account? <a href="login.php">Login</a>
</div>

</form>

</div>

</body>
</html>