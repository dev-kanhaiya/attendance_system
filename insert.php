<?php
include("db.php");
$con = $_POST['con'];
switch ($con) {
    case "daily_work":

        $date = $_POST['data1'];
        $time = $_POST['data2'];
        $description = $_POST['data3'];
        $user_id = $_POST['id'];


        $q = "INSERT INTO `daily_work`(`user_id`,`date`, `time`, `description`) VALUES ('{$user_id}','{$date}','{$time}','{$description}')";

        if (mysqli_query($conn, $q)) {
            echo "inserted";
        } else {
            echo "not inserted";
        }
        break;

    case "update":

        $date = $_POST['data1'];
        $time = $_POST['data2'];
        $description = $_POST['data3'];
        $uid = $_POST['uid'];

        $q = mysqli_query($conn, " UPDATE `daily_work` SET
   `date`='$date',`time`='$time',
    `description`='$description' WHERE id=$uid");

        if ($q) {
            echo "success";

        } else {
            echo "not success";
        }
        break;
    case "update_pass":

        $pass = md5($_POST['pass']);
        $uid = $_POST['uid'];
        $place = 'images/';
        $path = $place . basename($_FILES['img']['name']);
        $imgCheck = move_uploaded_file($_FILES['img']['tmp_name'], $path);
        if ($imgCheck) {
            $q = mysqli_query($conn, " UPDATE users SET
   `password`='$pass', `image`='$path'
     WHERE user_id=$uid");

            if ($q) {
                echo "Details Changed";

            } else {
                echo "not success";
            }
        } else {
            echo "img failed";
        }
        break;
    case "fetchdata":
        $id = $_POST['id'];

        $q = mysqli_query($conn, "Select * FROM `daily_work` WHERE id=$id");
        if ($q) {
            $row = mysqli_fetch_assoc($q);

            echo json_encode($row);

        }
        break;
    case "final":
        $id = $_POST['id'];

        $q = mysqli_query($conn, "UPDATE daily_work SET Status='submitted' WHERE id=$id");
        echo "update sdata set Status='submited' where id=$id";
        die;
        if ($q) {
            echo ("success");
        }
        break;

}
?>