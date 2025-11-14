<?php
include("../db.php");

if (isset($_POST['submit'])) {

    $id = $_POST['id'];

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desg = mysqli_real_escape_string($conn, $_POST['desg']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $updateQuery = "UPDATE users SET name='$name', desigination='$desg', email='$email', role='$role' WHERE user_id=$id";

    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('User updated successfully!');window.location.href='user_list.php';</script>";
        header('location:index.php');
    } else {
        echo "<script>alert('Update failed. Please try again.');</script>";
    }
}
?>
