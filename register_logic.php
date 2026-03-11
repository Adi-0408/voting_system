<?php
session_start();
include("connect.php");

$name = $_POST['name'];
$prn = $_POST['prn'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'];
$roll_no = $_POST['roll_no']; 
$role = 1;

// 1. Check Whitelist
$check_list = mysqli_query($connect, "SELECT * FROM allowed_voters WHERE roll_no='$roll_no'");
if(mysqli_num_rows($check_list) == 0){
    echo '<script>alert("Security Alert! This Roll No is not in the allowed list."); window.location="register.php";</script>';
    exit();
}

// 2. Check Duplicate
$row = mysqli_fetch_assoc($check_list);
if($row['is_registered'] == 1){
    echo '<script>alert("Fraud Alert! This Roll No has already registered."); window.location="register.php";</script>';
    exit();
}

if($password == $cpassword){
    $insert = mysqli_query($connect, "INSERT INTO users (username, prn, password, role, status, roll_no) VALUES ('$name', '$prn', '$password', '$role', 0, '$roll_no')");

    if($insert){
        mysqli_query($connect, "UPDATE allowed_voters SET is_registered=1 WHERE roll_no='$roll_no'");
        echo '<script>alert("Registration Successful!"); window.location = "login.php";</script>';
    } else {
        echo '<script>alert("Database Error!"); window.location = "register.php";</script>';
    }
} else {
    echo '<script>alert("Passwords do not match!"); window.location = "register.php";</script>';
}
?>