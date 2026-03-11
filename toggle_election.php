<?php
include("connect.php");
if(isset($_POST['toggleBtn'])){
    $current = $_POST['current_status'];
    $new = ($current == 1) ? 0 : 1;
    mysqli_query($connect, "UPDATE settings SET status='$new' WHERE id=1");
    header("location: admin_dashboard.php");
}
?>