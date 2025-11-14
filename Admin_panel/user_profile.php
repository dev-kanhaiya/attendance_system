<?php
include("../db.php");
if(isset($_POST['remove'])){
   
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Attendance Dashboard</title>
    <link rel="stylesheet" href="./CSS/AdminPanelStyle.css" />
    <link rel="stylesheet" href="./CSS/rest.css" />

    <!-- Font Awesome Cdn Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">


    <style>
        .users input {
            border-radius: 4px;
            height: 30px;
            float: right;
            box-shadow: inset 2px 2px 5px rgba(244, 241, 241, 0.2),
                /* Inner shadow */
                3px 3px 5px rgba(0, 0, 0, 0.3);
            /* Outer shadow */
        }
        .edit:hover{
background-color: transparent;
        }

    </style>
</head>

<body>
    <div class="container">
        <?php

        include("sidebar.php")
            ?>


        <section class="main">
            <div class="wrapper">
                <div class="title-text">
                    <div class="title login">Employee profile</div>

                </div>
                <?php
                $id = $_GET['id'];

                $sql = mysqli_query($conn, "SELECT * FROM users WHERE user_id={$id} ");

                if ($sql) {
                    while ($data = mysqli_fetch_assoc($sql)) {
                        ?>
                        <div class="form-container">

                            <div class="form-inner">
                                <form class="login" method="POST" action="update-user_profile.php">

                                    <div class="field">
                                        <h5>Username</h5>
                                        <input type="hidden" name="id" value="<?php echo $data['user_id']; ?> ">

                                        <input type="text" placeholder="user name" id="name"
                                            value="<?php echo $data['name']; ?>" name="name" required>

                                    </div><br>
                                    <div class="field">
                                        <h5>Desigination</h5>
                                        <input type="text" id="desg" name="desg" value="<?php echo $data['desigination']; ?>"
                                            placeholder="desigination" required>

                                    </div><br>

                                    <div class="field">
                                        <h5>Email</h5>
                                        <input type="text" id="email" name="email" value="<?php echo $data['email']; ?>"
                                            placeholder="Email Address" required>

                                    </div><br>
                                    <br>
                                    <div class="input-div pass ">
                                        <div class="div" style="display:flex;gap:50px; margin-left:10px;">
                                            <div style="">
                                                <input type="radio" class="val" value="<?php echo $data['role']; ?>" name="role"
                                                    id="role1">
                                                <label id="role" for="role1">User</label>
                                            </div>

                                            <div style="">
                                                <input type="radio" class="val" value="<?php echo $data['role']; ?>" name="role"
                                                    id="role2">
                                                <label id="role" for="role2">Admin</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="">
                                        <div class="btn-layer"></div>
                                        <input type="submit" class="btn btn-primary" id="btn" value="update" name="submit"
                                            style="width:10%; background-color:green;color:white;font-size:19px;margin-top:20px;">
                                            <?php
                                            if($data['email']==$_SESSION['user_email']){
                                                ?>
                                                <input type="button" class="btn btn-primary"  id="" value="Self Can Not Be Removed" 
                                                style="width:25%; background-color:blue;color:white;font-size:19px;margin-top:20px;">
                                           <?php
                                            }else{
                                                ?>
                                                <input type="button" class="btn btn-primary"  id="delete" value="Remove" 
                                                style="width:15%; background-color:red;color:white;font-size:19px;margin-top:20px;">
                                           <?php
                                            }
                                            ?>
                                            
                                        </div>
                                </form>

                            </div>
                            <?php
                    }
                }
                ?>
                </div>
                <br>
                <div class="form-inner">

                    <br>
                    <h1> Daily Work</h1>
                    <br>
                    <table id="employeeTable" class="table display responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>E-mail</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="workTable">

                            <?php

                            $sql1 = mysqli_query($conn, "SELECT * FROM daily_work d inner join users u on d.user_id =u.user_id WHERE u.user_id = $id AND d.Status='submitted' ");


                            if (mysqli_num_rows($sql) > 0) {


                                while ($r = mysqli_fetch_assoc($sql1)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $r['id']; ?></td>
                                        <td><?php echo $r['name']; ?></td>
                                        <td><?php echo $r['email']; ?></td>
                                        <td><?php echo $r['description']; ?></td>
                                        <td><?php echo $r['date']; ?></td>
                                        <td><?php echo $r['time']; ?>hours</td>
                                        <td>
                                            <a class="edit" href="update.php?id=<?php echo $r['id']; ?> "style="width:auto;">edit</a>
                                        </td>

                                    </tr>
                                    <?php
                                }
                            }
                            ?>

                        </tbody>

                    </table>

                </div>



                <div class="form-inner">

                    <br><br>
                    <h1>Attendance</h1>

                    <table class="table" id="employeeTable2">
                        <thead>
                            <tr>

                                <th>ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Date</th>
                                <th>Check IN</th>
                                <th>Check Out</th>
                                <th>Total Hours</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php



                            $q = mysqli_query($conn, "SELECT * FROM attendance a
              INNER JOIN users u ON a.user_id = u.user_id  WHERE u.user_id = $id");

                            if (mysqli_num_rows($q) > 0) {


                                while ($r = mysqli_fetch_assoc($q)) {
                                    ?>
                                    <tr>

                                        <td><?php echo $r['user_id']; ?></td>
                                        <td><?php echo $r['name']; ?></td>

                                        <td><?php echo $r['desigination']; ?></td>

                                        <td><?php echo $r['date']; ?></td>
                                        <td><?php echo $r['checkin_time']; ?></td>
                                        <td><?php echo $r['checkout_time']; ?></td>
                                        <td><?php echo $r['total_hours']; ?>&nbsp hours</td>

                                        <!-- <td><a class="profile-btn" href="../HTML/profile.html"><button>View</button></a></td> -->
                                        <td><a href="update2.php?id=<?php echo $r['user_id']; ?>" style="width:auto;" class="edit">edit</a></td>
                                        </th>

                                    </tr>
                                </tbody>
                                <?php

                                }
                            }
                            ?>


                    </table>

                </div>
            </div>





        </section>



        <section>

        </section>

    </div>
    <script src="https://smtpjs.com/v3/smtp.js"></script>
    <script type="text/javascript" src="./JS/register.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#delete').click(()=>{
                
                $.ajax({
                    url:"backend.php",
                    method:"post",
                    data:{uid:<?php echo $_GET['id']?>,
                    con:"delete"},
                    success:(ret)=>{
                       
                            window.location.href="index.php";
                      
                    }
                });
            });
            
            $('#employeeTable2').DataTable({
                // "paging": true,         // Enable pagination
                // "searching": true,      // Enable search box
                // "ordering": true,       // Enable column sorting
                // "info": true,           // Show "Showing X to Y of Z entries"
                // "lengthMenu": [10, 25, 50, 100], // Dropdown for entries per page
                // "responsive": true,      // Make it mobile-friendly
                // "order": [[0, "asc"]],  // Default order by first column (Name) ascending
                // "language": {
                //     "lengthMenu": "Show _MENU_ entries per page",
                //     "search": "Search:",
                //     "paginate": {
                //         "next": "Next",
                //         "previous": "Previous"
                // }
                // }
            });

        });
    </script>

    <script>
        $(document).ready(function () {
            $('#employeeTable').DataTable({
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