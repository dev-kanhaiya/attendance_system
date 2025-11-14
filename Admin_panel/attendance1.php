<?php
include("../db.php");

session_start();
if ($_SESSION['user_name'] == "") {
  header("Location: ../login.php");
  exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Attendance Dashboard</title>
  <link rel="stylesheet" href="./CSS/AdminPanelStyle.css" />
  <!-- Font Awesome Cdn Link -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>

<body>
  <div class="container">
    <?php

    include("sidebar.php")
      ?>


    <section class="main">
      <div class="main-top">
        <h1>Attendance</h1>
        <div>
          <?php
          include("header.php")
            ?>
        </div>
      </div>

      <div class="users">
        <?php

        $q = mysqli_query($conn, "SELECT * FROM users limit 4");
        if ($q) {
          while ($data2 = mysqli_fetch_assoc($q)) {
            ?>
            <div class="card">
              <img src="./Images/Coder.png">
              <h4><?php echo $data2['name']; ?></h4>
              <p><?php echo $data2['desigination']; ?></p>
              <!-- <a class="profile-btn" href="./HTML/profile.html"><button>Profile</button></a> -->
            </div>

            <?php
          }
        }
        ?>






      </div>

      <section class="attendance">
        <div class="attendance-list">
          <h1>Attendance List</h1>
         
          <table class="table">
            <thead>
              <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Department</th>
                <th>Date</th>
                <th>Join Time</th>
                <th>Logout Time</th>
                <th>Total Hours</th>
              </tr>
            </thead>
            <tbody>

              <?php



              $q = mysqli_query($conn, "SELECT * FROM attendance a
              INNER JOIN users u ON a.user_id = u.user_id");

              if (mysqli_num_rows($q) > 0) {


                while ($r = mysqli_fetch_assoc($q)) {
                  ?>
                  <tr>

                    <td><?php echo $r['user_id']; ?></td>
                    <td><?php echo $r['name']; ?></td>
                    </td>
                    <td><?php echo $r['desigination']; ?></td>
                    </td>
                    <td><?php echo $r['date']; ?></td>
                    <td><?php echo $r['checkin_time']; ?></td>
                    <td><?php echo $r['checkout_time']; ?></td>
                    <td><?php echo $r['total_hours']; ?>&nbsp hours</td>

                    <!-- <td><a class="profile-btn" href="../HTML/profile.html"><button>View</button></a></td> -->

                    </th>

                  </tr>
                </tbody>
                <?php

                }
              }
              ?>


          </table>
        </div>
      </section>
    </section>
  </div>

</body>

</html>