<?php
require_once 'config.php';
date_default_timezone_set("Asia/Manila");

$today = date("Y-m-d");
$current_time = date("H:i:s");
$message = "";

/* GET SELECTED EMPLOYEE */
$selected_id = $_GET['employee_id'] ?? '';

/* TIME IN */
if(isset($_POST['time_in'])){
    $id = $_POST['employee_id'] ?? '';

    if(empty($id)){
        $message = "Please select employee!";
    } else {

        // ✅ GET employee_number (IMPORTANT FIX)
        $empData = $conn->query("SELECT employee_number FROM employees WHERE id='$id'")->fetch_assoc();
        $emp_no = $empData['employee_number'];

        $check = $conn->query("SELECT * FROM attendance 
        WHERE employee_id='$id' AND date='$today'");

        if($check->num_rows == 0){

            $status = ($current_time > "08:00:00") ? "Late" : "Present";

            $image = $_POST['captured_image'];

            if(!empty($image)){
                $image = str_replace('data:image/png;base64,', '', $image);
                $image = str_replace(' ', '+', $image);
                $imageData = base64_decode($image);

                $fileName = "uploads/" . time() . "_" . $id . ".png";
                file_put_contents($fileName, $imageData);
            } else {
                $fileName = "";
            }

            // ✅ FIXED INSERT (added emp_no)
            $conn->query("INSERT INTO attendance(employee_id, emp_no, time_in, status, date)
            VALUES('$id', '$emp_no', '$current_time', '$status', '$today')");

            header("Location: ?employee_id=$id");
            exit;
        } else {
            $message = "Already timed in!";
        }
    }
}

/* TIME OUT */
if(isset($_POST['time_out'])){
    $id = $_POST['employee_id'] ?? '';

    if(empty($id)){
        $message = "Please select employee!";
    } else {

        $record = $conn->query("SELECT * FROM attendance 
        WHERE employee_id='$id' AND date='$today'")->fetch_assoc();

        if($record){
            $start = strtotime($record['time_in']);
            $end = strtotime($current_time);
            $hours = ($end - $start) / 3600;

            $conn->query("UPDATE attendance 
            SET time_out='$current_time', total_hours='$hours'
            WHERE employee_id='$id' AND date='$today'");

            header("Location: ?employee_id=$id");
            exit;
        } else {
            $message = "No time in found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Time Tracker</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}
body{
    display:flex;
    background:#f1f5f9;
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
    padding:8px 15px;
    background:#ef4444;
    border-radius:8px;
    text-decoration:none;
}

.container{
    display:flex;
    gap:20px;
    justify-content:center;
}

.left{
width:420px;
background:white;
padding:20px;
border-radius:12px;
}

.camera-box{
width:400px;
height:260px;
background:black;
border-radius:10px;
overflow:hidden;
margin:0 auto 20px auto;
}

#video{
width:100%;
height:100%;
object-fit:cover;
}

.clock{
    text-align:center;
    margin-bottom:20px;
}

.btn-group{
    display:flex;
    gap:10px;
    margin-top:15px;
}

button{
    flex:1;
    padding:10px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.in
{background:#22c55e;
color:white;
}

.out{background:#ef4444;color:white;}

.right{width:300px;}

.card{
background:#3b82f6;
color:white;
padding:15px;
border-radius:12px;
}

.log{
border-bottom:1px solid #ddd;
padding:10px 0;
}
select[name="employee_id"]{
    width: 380px;
    height: 30PX;
    margin: 0 auto;
    display: block;
}
.logout{
display:inline-block;
padding:8px 15px;
background:#ef4444;
color:white;
border-radius:8px;
text-decoration:none;
}
</style>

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
    <h2>Time Tracker</h2>
    <div class="nav-right">
        <select><option>Department</option></select>
    </div>
</div>


<!-- =============================================================================================== -->


<div class="container">

<div class="left">

<div class="camera-box">
<video id="video" autoplay playsinline></video>
</div>

<div class="clock">
<h1 id="clock"></h1>
<p id="date"></p>
</div>

<form method="POST" action="?employee_id=<?php echo $selected_id; ?>">

<select name="employee_id" required onchange="window.location='?employee_id='+this.value">
<option value="">Select employee</option>

<?php
$emp = $conn->query("SELECT * FROM employees");
while($e = $emp->fetch_assoc()){
    $selected = ($selected_id == $e['id']) ? 'selected' : '';
    echo "<option value='{$e['id']}' $selected>{$e['name']}</option>";
}
?>
</select>

<canvas id="canvas" style="display:none;"></canvas>
<input type="hidden" name="captured_image" id="captured_image">

<div class="btn-group">
<button type="submit" name="time_in" class="in" onclick="captureImage()">Time In</button>
<button type="submit" name="time_out" class="out">Time Out</button>
</div>

</form>

<br>
<p><?php echo $message; ?></p>

</div>

<div class="right">
<div class="card">
<h3>Time Logs</h3>

<?php
if(!empty($selected_id)){
    $logs = $conn->query("
    SELECT a.*, e.name 
    FROM attendance a 
    JOIN employees e ON a.employee_id=e.id 
    WHERE a.employee_id='$selected_id'
    ORDER BY a.id DESC
    ");
} else {
    $logs = $conn->query("
    SELECT a.*, e.name 
    FROM attendance a 
    JOIN employees e ON a.employee_id=e.id 
    ORDER BY a.id DESC LIMIT 5
    ");
}

while($log = $logs->fetch_assoc()){
echo "<div class='log'>
<strong>{$log['name']}</strong><br>
In: {$log['time_in']} | Out: {$log['time_out']}<br>
Status: {$log['status']}<br>";

if(!empty($log['image'])){
echo "<img src='{$log['image']}' width='100'>";
}

echo "</div>";
}
?>
</div>
</div>

</div>
</div>

<script>
const video = document.getElementById('video');

async function startCamera(){
    try{
        const stream = await navigator.mediaDevices.getUserMedia({ video:true });
        video.srcObject = stream;
    }catch(err){
        alert("Camera not working");
    }
}
startCamera();

function captureImage(){
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    ctx.drawImage(video, 0, 0);

    document.getElementById('captured_image').value =
        canvas.toDataURL('image/png');
}

function updateClock(){
const now = new Date();
document.getElementById("clock").innerHTML = now.toLocaleTimeString();
document.getElementById("date").innerHTML = now.toDateString();
}
setInterval(updateClock,1000);
updateClock();
</script>

</body>
</html>