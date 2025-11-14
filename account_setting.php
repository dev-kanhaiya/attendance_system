<!DOCTYPE html>
<html lang="en">

<body>
    <div class="container-scroller">
        <!-- partial:../../partials/_sidebar.html -->
        <?php
        include('sidebar.php');
        include('db.php');
        ?>
        <p id="uid" style="display: none;"><?php
        $uid = $_SESSION['user_id'];
        $id = $_SESSION['user_id'];
        $q = mysqli_query($conn, "SELECT * FROM users WHERE user_id=$uid");
        $data = mysqli_fetch_assoc($q);
        ?>
        </p>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:../../partials/_navbar.html -->
            <!-- partial -->
            <div class="main-panel" id="hell">
                <div class="content-wrapper" style="background-color: #A0C4DA">
                    <div class="page-header">
                        <h3 class="page-title">Update Your Details </h3>
                    </div>
                    <div class="row">
                        <div class="col-12 grid-margin stretch-card">
                            <div class="card" style="background-color: white;color:black;">
                                <div class="card-body">
                                    <h4 class="card-title" style="color: black">Your Details</h4>

                                    <form class="forms-sample">
                                        <div class="form-group">
                                            <label for="date" style="color: black">Name <span style="color:red;">*Only
                                                    admin can change
                                                    this!</span></label>
                                            <input type="text" class="form-control" id="name" value=""
                                                placeholder="<?php echo $data['name'] ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="time" style="color: black">E-mail <span style="color:red;">*Only
                                                    admin can change
                                                    this!</span></label>
                                            <input type="email" class="form-control" value="" id="email"
                                                placeholder="<?php echo $data['email'] ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="description" style="color: black">Designation <span
                                                    style="color:red;">*Only admin
                                                    can change
                                                    this!</span></label>
                                            <input type="text" class="form-control" value="" id="designation"
                                                placeholder="<?php echo $data['desigination'] ?>" readonly></input>
                                        </div>
                                        <div class="form-group">
                                            <label for="description" style="color: black">Password</label>
                                            <input type="text" style="background-color:transparent;color:black"
                                                class="form-control" placeholder="Enter new password"
                                                id="password"></input>
                                        </div>
                                        <div class="form-group">
                                            <label for="description" style="color: black;">Profile Photo</label>
                                            <input type="file" style="background-color:transparent;color:black"
                                                class="form-control" placeholder="Enter new password" id="img"></input>
                                        </div>

                                        <button class="btn btn-success d-block" type="button" id="btn"
                                            class="btn btn-success mr-2">Update</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content-wrapper ends -->
                <!-- partial:../../partials/_footer.html -->
                <footer class="footer" style="background-color: #A0C4DA">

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
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/hoverable-collapse.js"></script>
    <script src="assets/js/misc.js"></script>
    <script src="assets/js/settings.js"></script>
    <script src="assets/js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <!-- End custom js for this page -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#btn').click(() => {
            let uid = <?php echo $_SESSION['user_id'] ?>;
            let pass = $('#password').val();
            if (pass == "" || $('#img').val() == "") {
                alert('Enter fields');
            } else {
                var formData = new FormData();
                formData.append('con', "update_pass");
                formData.append('pass', pass,);
                formData.append('img', $('#img')[0].files[0]);
                formData.append('uid', uid);
                $.ajax({
                    url: "insert.php",
                    method: "post",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: (ret) => {
                        if (ret == "Details Changed") {
                            alert(ret + " Please log-In again");
                            window.location.href = 'Admin_panel/logout.php';
                        } else {
                            alert(ret);
                        }
                    }
                });
            }



        });
    </script>

</body>

</html>