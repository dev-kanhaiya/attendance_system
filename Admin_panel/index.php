<?php
include("../db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="./CSS/DashboardStyle.css" />
    <!-- Font Awesome Cdn Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">

</head>

<body>
    <div class="container">
        <?php

        include("sidebar.php")
            ?>


        <section class="main">
            <div class="main-top">
                <h1>Dashboard</h1>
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
                            <a class="profile-btn"
                                href="user_profile.php?id=<?php echo $data2['user_id']; ?>"><button>Profile</button></a>
                        </div>

                        <?php
                    }
                }
                ?>
            </div>

            <div class="attendance-list">
                <h1>Employees</h1>
                <table id="employeeTable" class="table display responsive nowrap" style="width:100%">
                    <thead>
                        <tr>

                            <th>Sr no.</th>
                            <th>Name</th>
                            <th>E-mail</th>
                            <th>Desigination</th>
                            <th>Role</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody id="workTable">
                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM users");

                        if (mysqli_num_rows($q) > 0) {

                            $i = 1;

                            while ($r = mysqli_fetch_assoc($q)) {
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $r['name']; ?></td>
                                    <td><?php echo $r['email']; ?></td>
                                    <td><?php echo $r['desigination']; ?></td>
                                    <td><?php echo $r['role']; ?></td>
                                    <td>
                                        <a class="profile-btn"
                                            href="user_profile.php?id=<?php echo $r['user_id']; ?>"><button>Profile</button></a>
                                    </td>

                                </tr>
                                <?php
                                $i++;
                            }


                        }
                        ?>

                    </tbody>

                </table>

            </div>


        </section>

        </section>
    </div>
    <!----------Scripts--------->
    <!---------Apex Charts liberary--------->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.js"></script>
    <script src="./JS/Dashboard.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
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