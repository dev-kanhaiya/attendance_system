<?php
session_start();
include("../db.php");

$condition = $_POST['con'];
switch ($condition) {
    case "register":
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $desigination = $_POST['desigination'];
            $role = $_POST['role'];
            $password = md5($_POST['pass']);

            $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
            if (mysqli_num_rows($check) > 0) {
                echo "Email ID already exist";
            } else {



                $sql = mysqli_query($conn, "INSERT INTO `users` (name,desigination, email, password,role) VALUES ('$name','$desigination' ,'$email', '$password','$role')");
                if ($sql) {
                    echo "success";

                } else {
                    echo "hello ";
                }
            }
        }

        break;

    case "getid":
        $conn = mysqli_connect("localhost", "root", "", "attendance_system");

        $name = $_POST['name'];
        $q = mysqli_query($conn, "SELECT `user_id` from `users` where name like '%$name%'");
        if ($q) {

            $row = mysqli_fetch_assoc($q);
            echo $row['user_id'];
        } else {
            echo "nothing coming";
        }
        break;

    case "fetchdata":
        $id = $_POST['user_id'];
        include("../db.php");
        $q = mysqli_query($conn, "SELECT * FROM daily_work d inner join users u on d.user_id =u.user_id where d.user_id=$id");



        if (mysqli_num_rows($q) > 0) {


            while ($r = mysqli_fetch_assoc($q)) {
                ?>
                <tr>

                    <td><?php echo $r['id']; ?></td>
                    <td><?php echo $r['name']; ?></td>

                    <td><?php echo $r['email']; ?>hours</td>

                    <td><?php echo $r['description']; ?></td>
                    <td><?php echo $r['date']; ?></td>
                    <td><?php echo $r['time']; ?></td>
                    </th>

                </tr>

                <?php

            }
        }


        break;
    case "update":
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['name'];
            $id = $_POST['uid'];
            $password = md5($_POST['pass']);

            // echo "UPDATE users SET name='$name',password='$password' WHERE user_id=$id";
            // die;
            $sql = mysqli_query($conn, "UPDATE users SET name='$name',password='$password' WHERE user_id=$id");
            if ($sql) {
                echo "success";


            } else {
                echo "hello ";
            }
        }
        break;
    case "delete":
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $uid = $_POST['uid'];
            $q = mysqli_query($conn, "DELETE FROM users WHERE user_id=$uid");


            if ($q) {
                echo "success";
            } else {
                echo "failed";
            }
        }
        break;
}


?>