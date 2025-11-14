<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Login</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <!-- endinject -->
  <!-- Layout styles -->
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- End layout styles -->
  <link rel="shortcut icon" href="index.png" />
  <style>
    body {
      background: linear-gradient(135deg, #1e1e2f, #25253b);
      color: white;
    }

    .card {
      background-color: transparent;
    }

    .card-body {
      box-shadow: 15px 15px 150px rgba(247, 245, 245, 0.2);
      background-color: black;
      border-radius: 15px;
      ;

    }
  </style>
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="row w-100 m-0">
        <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
          <div class="card col-lg-4 mx-auto">
            <div class="card-body px-5 py-5">
              <h3 class="card-title text-left mb-3">Login</h3>
              <form method="post">
                <div class="form-group">
                  <label>Username or email *</label>
                  <input type="text" id="email" name="email" class="form-control p_input" style=" color: white;">
                </div>
                <div class="form-group">
                  <label>Password *</label>
                  <input type="password" name="password" id="pass" class="form-control p_input" style=" color: white;">
                </div>

                <div class="form-group">
                  <label for="exampleSelectGender">Login Type</label>
                  <select class="form-control" id="role" style=" color: white;">
                    <option value="">--Select--</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                  </select>
                </div>

                <div class="text-center">
                  <button type="button" id="btn" class="btn btn-primary btn-block enter-btn">Login</button>
                </div>


              </form>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
      </div>
      <!-- row ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="assets/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="assets/js/off-canvas.js"></script>
  <script src="assets/js/hoverable-collapse.js"></script>
  <script src="assets/js/misc.js"></script>
  <script src="assets/js/settings.js"></script>
  <script src="assets/js/todolist.js"></script>
  <!-- endinject -->
  <script>
    $(document).ready(function () {
      $("#btn").click(function () {
        let role = $('#role').val();
        let email = $("#email").val();
        let pass = $("#pass").val();

        if (role == "" || email == "" || pass == "" || role == "") {
          alert("Fill all credentials");
        } else {
          $.ajax({
            url: "backend.php",
            method: "POST",
            data: {
              email: email,
              pass: pass,
              role: role
            },
            success: function (res) {
              if (res == "admin") {
                window.location.href = "admin_panel/index.php";
              } else if (res == "user") {
                window.location.href = "index.php";
              } else {
                alert(res);
              }
            }
          });
        }


      });
    });

  </script>
</body>

</html>