<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payroll System</title>
    <link rel="stylesheet" href="style.css">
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
</div>

<div class="main">

<div class="navbar">
    <h2>Payroll</h2>
    <div class="nav-right">
        <select><option>Department</option></select>
        <select><option>Position</option></select>
    </div>
</div>
<div class="container">

    <form action="payroll_form.php" method="GET">
        <label>Employee No:</label>
        <input type="text" name="emp_no" required>
        <button type="submit">Proceed</button>
    </form>

    <hr>

    <h3>Payroll Records</h3>

    <table>
        <tr>
            <th>Emp No</th>
            <th>Gross Pay</th>
            <th>Deductions</th>
            <th>Net Pay</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query("
            SELECT * FROM payroll 
            WHERE gross_pay > 0 AND net_pay > 0
            ORDER BY payroll_date DESC
        ");

        if($result && $result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                    <td>{$row['emp_no']}</td>
                    <td>₱".number_format($row['gross_pay'],2)."</td>
                    <td>₱".number_format($row['total_deductions'],2)."</td>
                    <td>₱".number_format($row['net_pay'],2)."</td>
                    <td>{$row['payroll_date']}</td>
                    <td>
                        <a href='payslip.php?id={$row['id']}' target='_blank'>Print</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr>
                <td colspan='6'>No payroll records found</td>
            </tr>";
        }
        ?>
    </table>
</div>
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
</style></div>
</body>
</html>