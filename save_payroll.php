<?php
require_once 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $emp_no = $_POST['emp_no'];
    $gross = $_POST['gross_pay'];
    $deductions = $_POST['total_deductions'];
    $net = $_POST['net_pay'];
    $date = date('Y-m-d');

    $sql = "INSERT INTO payroll (emp_no, gross_pay, total_deductions, net_pay, payroll_date)
            VALUES ('$emp_no', '$gross', '$deductions', '$net', '$date')";

    if($conn->query($sql)){
        header("Location: payroll.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>