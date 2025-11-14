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
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">


  <style>
    .edit:hover{
      background-color:transparent;
    }
    .users input {
      border-radius: 4px;
      height: 30px;
      float: right;
      box-shadow: inset 2px 2px 5px rgba(244, 241, 241, 0.2),
        /* Inner shadow */
        3px 3px 5px rgba(0, 0, 0, 0.3);
      /* Outer shadow */
    }
  </style>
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
              <img src="<?php $img;
              if ($data2['image'] == "") {
                $img = '../assets/images/faces/face15.jpg';
              } else {
                $img = "../" . $data2['image'];
              }
              echo $img; ?>">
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
          <table class="table" id="attendancetable">
            <thead>
              <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Department</th>
                <th>Date</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Total Hours</th>
                <th>Shift</th>
                <th>Action</th>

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
                    <td><?php echo $r['shift_type']; ?></td>

                    <!-- <td><a class="profile-btn" href="../HTML/profile.html"><button>View</button></a></td> -->

                    </th>
                    <td><a href="update2.php?id=<?php echo $r['user_id']; ?>" style="width:auto;" class="edit">edit</a></td>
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

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


  <!-- jQuery (Required for DataTables) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#attendancetable').DataTable({
        "paging": true,         // Enable pagination
        "searching": true,      // Enable search box
        "ordering": true,       // Enable column sorting
        "info": true,           // Show "Showing X to Y of Z entries"
        "lengthMenu": [10, 25, 50, 100], // Dropdown for entries per page
        "responsive": true,      // Make it mobile-friendly
        "order": [[0, "asc"]],  // Default order by first column (Name) ascending
        "language": {
          "lengthMenu": "Show _MENU_ entries per page",
          "search": "Search:",
          "paginate": {
            "next": "Next",
            "previous": "Previous"
          }
        }
      });
    });
  </script>


</body>

</html>