<!DOCTYPE html>
<html lang="en">

<head>

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="assets\css\datatable.css">

  <style>
    table thead {
      background-color: #BAD7E9;
    }

    table input {
      background-color: #BAD7E9 !important;
      color: black !important;

    }
  </style>

</head>

<body>
  <div class="container-scroller">
    <!-- partial:../../partials/_sidebar.html -->
    <?php
    include('sidebar.php');

    ?>
    <p id="uid" style="display: none;"><?php echo $_SESSION['user_id'];
    $id = $_SESSION['user_id']; ?></p>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:../../partials/_navbar.html -->

      <!-- partial -->
      <div class="main-panel" id="hell">
        <div class="content-wrapper" style="background-color: #BAD7E9;">
          <div class="page-header">
            <h3 class="page-title text-black">Daily Work</h3>

          </div>
          <div class="row">

            <div class="col-12 grid-margin stretch-card">
              <div class="card" style="background-color:white;color:black;border-radius:25px;">
                <div class="card-body">
                  <h4 class="card-title" style="color:black;">Submit your completed work</h4>

                  <form class="forms-sample">
                    <div class="form-group">
                      <label for="date" style="color:black;">Date</label>
                      <input type="date" class="form-control" id="date" placeholder=""
                        style="background-color:transparent;">
                    </div>
                    <div class="form-group">
                      <label for="time" style="color:black;">Time</label>
                      <input type="text" class="form-control" id="time" placeholder="Hours"
                        style="background-color:transparent;">
                    </div>
                    <div class="form-group">
                      <label for="description" style="color:black;">Description</label>
                      <textarea class="form-control" id="description" rows="4" style="background-color:transparent;"
                        placeholder="Write Your Task"></textarea>
                    </div>
                    <button class="btn btn-primary d-block" type="button" id="btn-load"
                      class="btn btn-primary mr-2">Submit</button>
                    <button class="btn btn-success d-none" id="btn-up">Update</button>
                  </form>
                </div>
              </div>
            </div>

            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card" style="background-color:white;color:black;border-radius:15px;">
                <div class="card-body" style="background-color:white;color:black;">
                  <h4 class="card-title" style="color:black;">Submitted Work</h4>

                  </p>




                  <div class="table-responsive">
                    <table id="dtbl" class="table" style="background-color:white;color:black; border:1px solid black">
                      <thead>
                        <tr style="color:black;">
                          <th style="color:black;"> Date </th>
                          <th style="color:black;"> Time </th>
                          <th style="color:black;"> Description </th>
                          <th style="color:black;"> Action </th>
                        </tr>
                      </thead>
                      <tbody>

                        <?php
                        include('db.php');
                        $q = mysqli_query($conn, "SELECT * FROM daily_work WHERE user_id='$id' AND Status='pending'");
                        if ($q) {
                          while ($row = mysqli_fetch_assoc($q)) {
                            ?>

                            <tr>
                              <td style="color:black;"><?php echo $row['date']; ?></td>
                              <td style="color:black;"><b style="color:black;"><?php echo $row['time']; ?> </b> hours</td>
                              <td style="color:black;"><?php echo $row['description']; ?></td>
                              <td><a href="#hell" id="userID" onclick="getdata(<?php echo $row['id']; ?>)" class=" edi"
                                  style="text-decoration:none;" value=""><i class="text-primary">Edit</i>
                                  </i></a>
                                <a href="#" id="userID" onclick="finaldata(<?php echo $row['id'] ?>)" class=" edi"
                                  style="text-decoration:none;margin-left:15px;" value=""><i class="text-success">Submit</i></a>
                              </td>

                            </tr>


                            <?php
                          }
                        }
                        ?>

                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card" style="background-color:white;color:black;border-radius:15px;">
                <div class="card-body">
                  <h4 class="card-title" style="color:black;">Final Submitted Work</h4>

                  </p>
                  <div class="table-responsive">

                    <table class="table" id="attendancetable">
                      <thead>
                        <tr>

                          <th>Date</th>
                          <th>Time</th>
                          <th>Description</th>
                        </tr>
                      </thead>
                      <tbody>


                        <?php
                        include('db.php');
                        $q = mysqli_query($conn, "Select * FROM daily_work WHERE Status='submitted'");


                        if ($q) {
                          while ($r = mysqli_fetch_assoc($q)) {
                            ?>

                            <tr>
                              <td style="color:black;"><?php echo $r['date']; ?></td>
                              <td style="color:black;"><b style="color:black;"><?php echo $r['time']; ?> </b> hours</td>
                              <td style="color:black;"><?php echo $r['description']; ?></td>
                            </tr>

                          
                          <?php
                          }
                        }
                        ?>

</tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        <footer class="footer" style="background-color:#BAD7E9;color:black;">

        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->

  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->

  <!-- <script src="assets/vendors/js/vendor.bundle.base.js"></script>  -->
  <script src="assets/vendors/js/vendor.bundle.base.js"></script>
  <script src="assets/js/off-canvas.js"></script>
  <script src="assets/js/hoverable-collapse.js"></script>
  <script src="assets/js/misc.js"></script>
  <script src="assets/js/settings.js"></script>
  <script src="assets/js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page -->
  <!-- End custom js for this page -->
  <!-- jQuery CDN Link -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


  <script type="text/javascript" charset="utf8"
    src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

  <script>
    var pid;
    let getdata = (id) => {
      pid = id;
      $("#btn-load").removeClass('d-block');
      $("#btn-load").addClass('d-none');
      $("#btn-up").removeClass('d-none');
      $("#btn-up").removeClass('d-block');
      // alert();
      $.ajax({
        url: "insert.php",
        method: "POST",
        data: {
          id: id,
          con: "fetchdata"
        },
        success: (ret) => {
          let jsondata = JSON.parse(ret);
          console.log(jsondata.date);
          $("#date").val(jsondata.date);
          $("#time").val(jsondata.time);
          $("#description").val(jsondata.description);

        }
      });
    }


    $(document).ready(function () {
      $('#dtbl').DataTable();
      console.log("hello world");
      $("#btn-load").on("click", () => {
        senddata("daily_work")
      });

      $("#btn-up").on("click", () => {
        senddata("update")
      });

      function senddata(que) {
        let date = $('#date').val();
        let time = $("#time").val();
        let desc = $("#description").val();
        let user_id = document.querySelector("#uid").innerHTML;

        console.log(date, time, desc, user_id);

        if (date == "" || time == "" || desc == "") {
          alert("all fields are required");
        }
        else {
          $.ajax({
            url: 'insert.php',
            type: 'POST',
            data: {
              data1: date,
              data2: time,
              data3: desc,
              id: user_id,
              uid: pid,

              con: que
            },
            success: function (data) {
              alert(data);
              window.location.reload();
            }

          });
        }
      }
    });
  </script>
  <script>
    function finaldata(dd) {

      $.ajax({
        url: 'insert.php',
        type: 'POST',
        data: {
          id: dd,
          con: "final"
        },
        success: function (data) {
          // console.log(data);
          window.location.reload();
        }
      })

    }
  </script>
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