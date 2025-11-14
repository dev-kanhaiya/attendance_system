<?php
require('db.php');
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = md5($_POST['pass']);
    $role = $_POST['role'];

    $q = $conn->prepare("SELECT * FROM users WHERE email=? AND password=? AND role=?");
    $q->bind_param("sss", $email, $pass, $role);
    $q->execute();
    $res = $q->get_result();


    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();

        $_SESSION['user_name'] = $row['name'];
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['user_img'] = $row['image'];
        $_SESSION['user_role'] = $row['role'];
        if ($role == "admin") {
            echo "admin";
        } else if ($role == "user") {
            echo "user";
        } else {
            echo "nothing";
        }
    } else {
        echo "Invalid credentials";
    }

    $q->close();
}
?>