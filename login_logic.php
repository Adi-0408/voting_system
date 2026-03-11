<?php
session_start();
include("connect.php");

$prn = $_POST['prn'];
$password = $_POST['password'];
$role = 1; // Voter

// Check Voter
$check = mysqli_query($connect, "SELECT * FROM users WHERE prn='$prn' AND password='$password' AND role='$role'");

if(mysqli_num_rows($check) > 0){
    $userdata = mysqli_fetch_array($check);
    $_SESSION['userdata'] = $userdata;
    $_SESSION['status'] = $userdata['status'];
    echo '<script>window.location = "dashboard.php";</script>';
}
else{
    // Check Admin (Role 2)
    $check_admin = mysqli_query($connect, "SELECT * FROM users WHERE prn='$prn' AND password='$password' AND role=2");
    if(mysqli_num_rows($check_admin) > 0){
        $userdata = mysqli_fetch_array($check_admin);
        $_SESSION['userdata'] = $userdata;
        $_SESSION['id'] = $userdata['id']; // Important for Admin check
        echo '<script>window.location = "admin_dashboard.php";</script>';
    } else {
        echo '<script>alert("Invalid PRN or Password!"); window.location = "login.php";</script>';
    }
}
?>