<?php
include "config/db.php";

$id = $_POST['id'];
$fullname = $_POST['fullname'];
$username = $_POST['username'];
$email = $_POST['email'];
$branch = $_POST['branch'];

// Prepare statement (SAFE)
$stmt = $conn->prepare("UPDATE users SET fullname=?, username=?, email=?, branch=? WHERE id=?");
$stmt->bind_param("ssssi", $fullname, $username, $email, $branch, $id);

if($stmt->execute()){
    header("Location: dashboard.php?update=success");
} else {
    echo "Error updating record: " . $conn->error;
}
?>