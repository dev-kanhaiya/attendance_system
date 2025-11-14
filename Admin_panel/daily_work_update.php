<?php
include("../db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $name = $_GET['name'];
    $desg = $_GET['desg'];
    $email = $_GET['email'];
    $role = $_GET['role'];

    $sql = "UPDATE `users` SET `name`='$name', `desigination`='$desg', `email`='$email', `role`='$role' WHERE `user_id`='$id'";
    $r = mysqli_query($conn, $sql);

    if ($r) {
        header("Location:user_profile.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>