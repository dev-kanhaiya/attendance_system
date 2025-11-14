<?php
include("db.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>


  <style>
    * {
      
      color: white;
      box-sizing: border-box;
      margin: 0;
      padding: 0;

    }

    /* Navbar Styling */
    .navbar2 {
      box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
      margin: 30px auto;
      /* Centering */
      border-radius: 10px;
      width: 90%;
      max-width: 1200px;
    }

    /* Main Box Styling */
    .box {
      color: white;
      background-color: #444;
      padding: 15px;
      border-radius: 8px;
      height: auto;
      max-height: 500px;
      width: 90%;
      max-width: 1000px;
      overflow: hidden;
      border: 1px solid whitesmoke;
      margin: 0 auto;
    }

    /* Scrollable List */
    .list {
      overflow-y: auto;
      max-height: 400px;
      display: flex;
      flex-direction: column;
    }

    /* Individual Items */
    .item {
      display: flex;
      align-items: center;
      padding: 6px 0;
      border-bottom: 1px solid #ddd;
    }

    /* Date Section */
    .date {
      min-width: 50px;
      text-align: center;
      font-weight: bold;
      font-size: 14px;
    }

    /* Progress Bar */
    .lineBox {
      flex-grow: 1;
      background-color: #f0f0f0;
      height: 8px;
      border-radius: 4px;
      margin: 0 10px;
      overflow: hidden;
    }

    .line {
      height: 100%;
      border-radius: 4px;
      background-color: #4caf50;
    }

    .time {
      min-width: 60px;
      text-align: center;
      font-size: 13px;
      color: white;
    }

    /* Weekend Line Color */
    .weekend .line {
      background-color: #f4c6c7;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
      .navbar2 {
        width: 95%;
      }

      .box {
        width: 95%;
        max-height: 450px;
      }

      .list {
        max-height: 350px;
      }
    }

    @media (max-width: 768px) {
      .navbar2 {
        width: 100%;
        margin-left: 0;
      }

      .box {
        width: 100%;
        padding: 10px;
      }

      .date,
      .time {
        font-size: 12px;
      }

      .lineBox {
        height: 6px;
      }
    }

    @media (max-width: 480px) {
      .box {
        padding: 8px;
      }

      .item {
        flex-direction: column;
        align-items: flex-start;
      }

      .date,
      .time {
        width: 100%;
        text-align: left;
        font-size: 12px;
      }

      .lineBox {
        width: 100%;
        height: 6px;
        margin: 5px 0;
      }
    }
  </style>

</head>

<body style="background-color: #BAD7E9;">
  <div class="container-scroller">
    <!-- partial:partials/_sidebar.html -->
    <?php
    include('sidebar.php');
    $id = $_SESSION['user_id'];
    ?>

    <div class="container-fluid page-body-wrapper" >
      <!-- partial:partials/_navbar.html -->

      <!-- partial -->
      <div class="main-panel" >
        <div class="content-wrapper" style="background-color: #BAD7E9;">
          <div class="row">

          </div>
          <div class="row" style="background-color: #BAD7E9;">
            <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
              <div class="card" style="background-color: #BAD7E9;border:none;">
                <div class="card-body" >
                  <div class="row">
                    
                    <?php
                    $data;
                    date_default_timezone_set('Asia/Kolkata');
                    $starttime;
                    $stoptime;
                    $q = mysqli_query($conn, "SELECT * FROM attendance WHERE user_id=$id ORDER BY date DESC LIMIT 1");

                    if (mysqli_num_rows($q) > 0) {
                      $data = mysqli_fetch_assoc($q);
                      if (date("l") == "Saturday" || date("l") == "Sunday") {
                        ?>
                        <button class="btn btn-primary" style="height:40px;" disabled>Weekend</button>
                        <?php

                      } else {
                        if ($data['date'] == date('Y-m-d')) {
                          if ($data['checkout_time'] != NULL) {
                            
                            ?>
                            <script>
                              let a=false;
                              </script>
                            <button id="in" class="btn btn-primary" disabled>Attendance marked</button>

                            <?php
                          } else {
                            ?>
                    <script>
                              let a=true;
                              </script>
                            <button id="out" onclick="" class="btn btn-danger">Check Out</button>
                            <?php
                          }
                        } else {

                          ?>
                          <button id="in" class="btn btn-success">Check In</button>
                          <?php
                        }
                      }
                    } else {
                      ?>
                      <button id="in" class="btn btn-success">Check In</button>
                      <?php

                    }

                    ?>



                  </div>
                </div>
              </div>

            </div>

          </div>
          <div id="progressContainer" >
            <div id="progressBar" class="" style="color:black"></div>
          </div>

          <div class="container mt-3" >
            <div class="box" style="background-color: white; color:black;">
              <h2 style="color:black">Your Daily Attendance Record
              </h2>
              <div class="list" id="list" style="color:black"></div>
            </div>
          </div>
        </div>

        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer" style="background-color: #BAD7E9;">

        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="assets/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="assets/vendors/chart.js/Chart.min.js"></script>
  <script src="assets/vendors/progressbar.js/progressbar.min.js"></script>
  <script src="assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
  <script src="assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
  <script src="assets/vendors/owl-carousel-2/owl.carousel.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="assets/js/off-canvas.js"></script>
  <script src="assets/js/hoverable-collapse.js"></script>
  <script src="assets/js/misc.js"></script>
  <script src="assets/js/settings.js"></script>
  <script src="assets/js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page -->
  <script src="assets/js/dashboard.js"></script>
  <!-- End custom js for this page -->

  <!-- DON'T TOUCH IT BHUL KE BHI MAT CHHUNA-->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    
    $(document).ready(() => {
     
      let intervl=setInterval(() => {
        console.log(".");
    let time=new Date();
    if(time.getHours()===23&&time.getMinutes()===59&time.getSeconds()===10){
      if(a){
        getLocation("checkout");
            clearInterval(intervl);
      }
        }
}, 1000);
    

      $('#in').click(() => {
        getLocation("checkin");
       
      });

      $('#out').click(() => {
        getLocation("checkout");
      });

      let getLocation = (type) => {
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition((position) => {
            let latitude = position.coords.latitude;
            let longitude = position.coords.longitude;
            sendData(type, latitude, longitude);
          });
        } else {
          alert("Geolocation not supported!");
        }
      }

      let sendData = (type, latitude, longitude) => {
        $.ajax({
          url: "mark_attendance.php",
          method: "POST",
          data: {
            type: type,
            latitude: latitude,
            longitude: longitude
          },
          success: (ret) => {
            // alert(ret);
            window.location.reload();

          }
        });
      }
    });

  </script>
  <!-- DON'T TOUCH IT BHUL KE BHI MAT CHHUNA-->

  <?php
  // Database connection
  
  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Fetch data from database
  $sql = "SELECT * FROM attendance where user_id=$id"; // Change 'attendance_table' to your table name
  $result = $conn->query($sql);

  $attendanceData = [];

  while ($row = $result->fetch_assoc()) {
    $attendanceData[] = $row;
  }

  // Convert PHP array to JSON
  $jsonData = json_encode($attendanceData);
  ?>

  <script>

    let attendanceData = <?php echo $jsonData; ?>;

    console.log(attendanceData);
    let dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    let html = '';

    attendanceData.forEach(row => {
      let dateObj = new Date(row.date);
      // console.log(dateObj);
      let dayName = dayNames[dateObj.getDay()];
      let isOff = (dayName === 'Sat' || dayName === 'Sun');
      let hrs = isOff ? 0 : row.total_hours;
      console.log("Hours:", hrs);

      let hrsTxt;
      if (row.total_hours == null) {
        hrsTxt = "00:00";
      } else {

        hrsTxt = (hrs < 10 ? '0' : '') + hrs;
      }

      console.log(hrsTxt);
      let barSize = (hrs / 8) * 100;

      html += `
                <div class="item ${isOff ? 'weekend' : ''}"  >
                    <div style="color:black;" class="date">${dayName}<br><small style="color:black;">${dateObj.getDate()}</small></div>
                    <div class="lineBox" >
                        <div class="line" style="width:${barSize}%;max-width:100%;color:black;"></div>
                    </div>
                    <div class="time" style="color:black;">${hrsTxt}<br>Hrs</div>
                </div>
            `;
    });

    document.getElementById('list').innerHTML = html;
  </script>

</body>

</html>