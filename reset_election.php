<?php
session_start();
include("connect.php");

// Security Check: Only Admin can reset
if(!isset($_SESSION['userdata']) || $_SESSION['userdata']['role'] != 2){
    header("location: login.php");
    exit();
}

if(isset($_POST['resetBtn'])){
    // 1. Delete all Candidates (Clean Slate)
    $delete_candidates = mysqli_query($connect, "TRUNCATE TABLE candidates");

    // 2. Reset Users' Voting Status (So they can vote again in the new election)
    $reset_users = mysqli_query($connect, "UPDATE users SET status=0");

    // 3. Reset Election Status to ON
    $reset_settings = mysqli_query($connect, "UPDATE settings SET status=1 WHERE id=1");

    if($delete_candidates && $reset_users){
        echo '<script>
                alert("Election Reset Successfully! All candidates deleted and vote counts reset.");
                window.location = "admin_dashboard.php";
              </script>';
    } else {
        echo '<script>
                alert("Error resetting election!");
                window.location = "admin_dashboard.php";
              </script>';
    }
}
?>