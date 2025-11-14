<?php
session_start();
$_SESSION['user_name'] = "";
$_SESSION['user_id'] = "";
$_SESSION['user_role'] = "";
echo true;
header('Location:../login.php');
?>