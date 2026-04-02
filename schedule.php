<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "scheduling_system";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS $db");
$conn->select_db($db);

$conn->query("
    CREATE TABLE IF NOT EXISTS schedules (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        position VARCHAR(100),
        date DATE,
        start_shift TIME,
        end_shift TIME,
        break_minutes INT,
        ot_hours INT,
        nightdiff_hours INT,
        restday_hours INT
    )
");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $conn->prepare("INSERT INTO schedules 
        (name, position, date, start_shift, end_shift, break_minutes, ot_hours, nightdiff_hours, restday_hours) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ssssssiii",
        $_POST['name'],
        $_POST['position'],
        $_POST['date'],
        $_POST['start_shift'],
        $_POST['end_shift'],
        $_POST['break_minutes'],
        $_POST['ot_hours'],
        $_POST['nightdiff_hours'],
        $_POST['restday_hours']
    );

    if ($stmt->execute()) {
        echo "<p class='success'>Schedule saved successfully!</p>";
    } else {
        echo "<p class='error'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$result = $conn->query("SELECT * FROM schedules ORDER BY date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Personnel Schedule</title>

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
}

        h2 {
            text-align: center;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: auto;
        }

        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        form input {
            width: 100%;
            padding: 8px;
            margin: 6px 0 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th {
            background: #007bff;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .success {
            text-align: center;
            color: green;
        }

        .error {
            text-align: center;
            color: red;
        }
    </style>
</head>
<!-- ================================================================================================ -->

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
    <h2>Schedule</h2>
    <div class="nav-right">
        <select><option>Department</option></select>
        <select><option>Position</option></select>
    </div>
</div>


<!-- =============================================================================================== -->
<body>

<div class="container">

    <h2>Add Schedule</h2>
    <form method="POST">
        Name: <input type="text" name="name" required>
        Position: <input type="text" name="position" required>
        Date: <input type="date" name="date" required>
        Start Shift: <input type="time" name="start_shift" required>
        End Shift: <input type="time" name="end_shift" required>
        Break Minutes: <input type="number" name="break_minutes">
        OT Hours: <input type="number" name="ot_hours">
        Night Diff Hours: <input type="number" name="nightdiff_hours">
        Restday Hours: <input type="number" name="restday_hours">
        <button type="submit">Submit</button>
    </form>

    <h2>Schedule List</h2>
    <table>
        <tr>
            <th>Name</th><th>Position</th><th>Date</th>
            <th>Start Shift</th><th>End Shift</th>
            <th>Break Minutes</th><th>OT Hours</th>
            <th>Nightdiff Hours</th><th>Restday Hours</th>
        </tr>

        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['position']) ?></td>
                <td><?= $row['date'] ?></td>
                <td><?= $row['start_shift'] ?></td>
                <td><?= $row['end_shift'] ?></td>
                <td><?= $row['break_minutes'] ?></td>
                <td><?= $row['ot_hours'] ?></td>
                <td><?= $row['nightdiff_hours'] ?></td>
                <td><?= $row['restday_hours'] ?></td>
            </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='9'>No schedules found.</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>