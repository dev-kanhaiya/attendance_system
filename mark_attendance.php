<?php
session_start();
include("db.php");

date_default_timezone_set('Asia/Kolkata');


$user_id = $_SESSION['user_id'];
$type = $_POST['type'];
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];
$cDate = date(format: 'Y-m-d');

$currentTime = strtotime(date("H:i"));
$cutoffTime = strtotime("10:10");

$shift_type = ($currentTime < $cutoffTime) ? "Full Day" : "Half Day";
$checkin_time;
echo $shift_type;
if ($type == "checkin") {


    $que = "SELECT * FROM attendance WHERE `user_id`=$user_id AND `date`= '$cDate'";
    $q = mysqli_query($conn, $que);
    $fetch = mysqli_fetch_assoc($q);

    if (mysqli_num_rows($q) > 0) {
        echo "Attendece Marked";
    } else {
        $checkin_time = date("Y-m-d H:i:s");
        $sql = "INSERT INTO attendance (user_id, checkin_time, latitude, longitude,shift_type) 
            VALUES ('$user_id', '$checkin_time', '$latitude', '$longitude','$shift_type') 
            ON DUPLICATE KEY UPDATE checkin_time='$checkin_time'";
        mysqli_query($conn, $sql);
        echo "Checked in at: " . $checkin_time;
    }
} else if ($type == "checkout") {
    $que = "SELECT * FROM attendance WHERE `user_id`=$user_id AND `date`= '$cDate'";
    $q = mysqli_query($conn, $que);
    $fetch = mysqli_fetch_assoc($q);
    $checkin = $fetch['checkin_time'];

    $start_time = $checkin;
    $stop_time = date(format: 'Y-m-d H:i:s');

    // Convert time to seconds
    $start_seconds = strtotime($start_time);
    $stop_seconds = strtotime($stop_time);

    // Calculate the difference
    $diff_seconds = $stop_seconds - $start_seconds;

    // Convert seconds to hours, minutes, and seconds
    $hours = $diff_seconds / 3600;


    $checkout_time = date("Y-m-d H:i:s");
    $sql = "UPDATE attendance SET checkout_time='$checkout_time', total_hours=$hours WHERE user_id='$user_id' and `date`='$cDate'";
    mysqli_query($conn, $sql);
    echo "Checked out at: " . $hours;
}
?>