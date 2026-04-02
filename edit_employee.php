<?php
require_once 'config.php';

if(!isset($_GET['id'])){
    header("Location: employees.php");
    exit();
}

$id = (int) $_GET['id']; // ✅ FIX: ensure integer

/* GET EXISTING DATA (SAFE PREPARE) */
$stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$row = $result->fetch_assoc();

/* ✅ FIX: if no record found */
if(!$row){
    echo "Employee not found.";
    exit();
}

/* UPDATE EMPLOYEE */
if(isset($_POST['update'])){

    $name = $_POST['name'];
    $employee_number = $_POST['employee_number'];
    $position = $_POST['position'];
    $branch = $_POST['branch'];
    $department = $_POST['department'];
    $hire_date = $_POST['hire_date'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("UPDATE employees SET 
        name=?,
        employee_number=?,
        position=?,
        branch=?,
        department=?,
        hire_date=?,
        email=?,
        phone=?
        WHERE id=?");

    $stmt->bind_param("ssssssssi",
        $name,
        $employee_number,
        $position,
        $branch,
        $department,
        $hire_date,
        $email,
        $phone,
        $id
    );

    if($stmt->execute()){
        header("Location: employees.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Employee</title>

<style>
    *{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
display:flex;
background:whitesmoke;
color:darkblue;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#0f172a;
    padding:20px;
    position:fixed;
    color:white;
}

.logo{
    font-size:20px;
    margin-bottom:30px;
}
.logo span{
    color:#3b82f6;
}

.menu{
    list-style:none;
}
.menu li{
    margin-bottom:10px;
}

.menu a{
    display:block;
    padding:10px;
    border-radius:8px;
    color:#cbd5f5;
    text-decoration:none;
}

.menu a:hover{
    background:#1e293b;
    color:white;
}

.main{
    margin-left:250px;
    width:100%;
    padding:20px;
}

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:white;
    padding:15px 20px;
    border-radius:10px;
    margin-bottom:20px;
}

.nav-right{
    display:flex;
    gap:10px;
}

.form-box{
    background:white;
    padding:20px;
    border-radius:10px;
    width:400px;
}

input, select{
    width:100%;
    padding:8px;
    margin-bottom:10px;
    border-radius:5px;
    border:1px solid #ccc;
}

button{
    padding:10px;
    width:100%;
    background:#0b1220;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;

}
.form-box{
    background:white;
    padding:20px;
    border-radius:10px;
    width:400px;

    /* ✅ center horizontally & vertically */
    margin:auto;
    margin-top:50px;
}
</style>

</head>
<!-- ================================================================================================== -->

</head>

<body>

<div class="sidebar">
    <h2 class="logo">THESIS <span>TITLE</span></h2>
    <ul class="menu">
       <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="employees.php">Employees</a></li>
        <li><a href="time_tracker.php">Time Tracker</a></li>
        <li><a href="attendance.php">Attendance</a></li>
        <li><a href="payroll.php">Payroll</a></li>
        <li><a href="schedule.php">Schedule</a></li>
    
    </ul>
</div>

<div class="main">

<div class="navbar">
    <h2>Dashboard</h2>
    <div class="nav-right">
        <select><option>Department</option></select>
        <select><option>Position</option></select>
    </div>
</div>


<!-- =============================================================================================== -->
<body>

<div class="form-box">
<h2>Edit Employee</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

<input type="text" name="employee_number" value="<?php echo htmlspecialchars($row['employee_number']); ?>">

<input type="text" name="position" value="<?php echo htmlspecialchars($row['position']); ?>">

<select name="branch" required>
    <option value="Binangonan Highway" <?php if($row['branch']=="Binangonan Highway") echo "selected"; ?>>Binangonan Highway</option>
    <option value="Sumulong Highway" <?php if($row['branch']=="Sumulong Highway") echo "selected"; ?>>Sumulong Highway</option>
    <option value="Shell Marcos" <?php if($row['branch']=="Shell Marcos") echo "selected"; ?>>Shell Marcos</option>
</select>

<input type="text" name="department" value="<?php echo htmlspecialchars($row['department']); ?>">

<input type="date" name="hire_date" value="<?php echo $row['hire_date']; ?>">

<input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>">

<input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>">

<button type="submit" name="update">Update Employee</button>

</form>
</div>

</body>
</html>