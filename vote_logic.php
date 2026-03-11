<?php
session_start();
include("connect.php");

$votes = $_POST['gvotes'];
$total_votes = $votes + 1;
$gid = $_POST['gid'];
$uid = $_SESSION['userdata']['id'];

// 1. Update Candidate Votes
$update_votes = mysqli_query($connect, "UPDATE candidates SET votes='$total_votes' WHERE id='$gid'");

// 2. Update User Status
$update_user_status = mysqli_query($connect, "UPDATE users SET status=1 WHERE id='$uid'");

if($update_votes and $update_user_status){
    // Update Session Data so page doesn't need re-login
    $_SESSION['userdata']['status'] = 1;
    $_SESSION['status'] = 1;
    
    echo '<script>alert("Voting Successful!"); window.location="dashboard.php";</script>';
} else {
    echo '<script>alert("Technical Error!"); window.location="dashboard.php";</script>';
}
?>