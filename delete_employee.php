<?php
require_once 'config.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // 1. Delete related attendance records first
    $conn->query("DELETE FROM attendance WHERE employee_id=$id");

    // 2. Then delete employee
    $conn->query("DELETE FROM employees WHERE id=$id");

    header("Location: employees.php");
    exit();
} else {
    echo "Invalid request.";
}
?>