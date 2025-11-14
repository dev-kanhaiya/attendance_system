<?php
include("../db.php");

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
        .edit:hover {
            background-color: transparent;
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
                <h1>Daily Work List</h1>
                <div>
                    <?php
                    include("header.php")
                        ?>
                </div>
            </div>

            <section class="attendance">

                <div class="attendance-list">
                    <h1> Work List</h1>
                    <table id="employeeTable" class="table display responsive nowrap" style="width:100%">
                        <thead>
                            <tr>

                                <th>ID</th>
                                <th>Name</th>
                                <th>E-mail</th>

                                <th>Description</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Edit</th>

                            </tr>
                        </thead>
                        <tbody id="workTable">
                            <?php
                            $q = mysqli_query($conn, "SELECT * FROM daily_work d inner join users u on d.user_id =u.user_id WHERE d.Status = 'submitted'");

                            if (mysqli_num_rows($q) > 0) {


                                while ($r = mysqli_fetch_assoc($q)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $r['id']; ?></td>
                                        <td><?php echo $r['name']; ?></td>
                                        <td><?php echo $r['email']; ?></td>
                                        <td><?php echo $r['description']; ?></td>
                                        <td><?php echo $r['date']; ?></td>
                                        <td><?php echo $r['time']; ?>hours</td>
                                        <td><a class="edit" style="width:auto;" href="update.php?id=<?php echo $r['id']; ?> ">edit</a> </td>

                                    </tr>
                                    <?php
                                }
                            }
                            ?>

                        </tbody>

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