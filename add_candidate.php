<?php
include("connect.php");
if(isset($_POST['addBtn'])){
    $name = $_POST['cname'];
    $party = $_POST['cparty'];
    $image = $_FILES['cphoto']['name'];
    $tmp_name = $_FILES['cphoto']['tmp_name'];

    move_uploaded_file($tmp_name, "uploads/$image");
    mysqli_query($connect, "INSERT INTO candidates (name, party_name, photo, votes) VALUES ('$name', '$party', '$image', 0)");
    header("location: admin_dashboard.php");
}
?>