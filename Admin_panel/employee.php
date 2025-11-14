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
    <style>
        .card {
            width: 100%;
            height: 150px;
            margin: 15px 0;
            border: 1px solid orange;
            border-radius: 8px;
            position: relative;
            box-shadow: inset 0px 0px 3px rgba(0, 0, 0, 0.5), 10px 10px 10px 10px rgba(176, 233, 240, 0.2);
            transition: box-shadow 0.2s ease-in-out;

            justify-content: center;
            align-items: center;
            text-align: center;
            z-index: -1;

        }

        /* Inner shadow effect */
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;

            border-radius: 8px;
            pointer-events: none;
        }

        /* Add shadow on hover */
        .card:hover {

            box-shadow: inset 0px 0px 3px rgba(0, 0, 0, 0.5), 0px 0px 10px rgb(68, 207, 222);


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
                <h1>Employee List</h1>
                <div>
                    <?php
                    include("header.php")
                        ?>
                </div>
            </div>
            <div class="users" style="flex-wrap: wrap;">
                <?php



                $q = mysqli_query($conn, "SELECT * FROM users ");
                if ($q) {
                    while ($data2 = mysqli_fetch_assoc($q)) {
                        ?>
                        <div class="card" style="width:30%;">
                            <img src="./Images/Coder.png">
                            <h4><?php echo $data2['name']; ?></h4>
                            <p><?php echo $data2['desigination']; ?></p>
                            <!-- <a class="profile-btn" href="#"><button>Profile</button></a> -->
                        </div>

                        <?php
                    }
                }
                ?>
            </div>

            <!-- <div class="charts">
                <div class="charts-card">
                    <p class="chart-title"> Time </p>
                    <div id="bar-chart"></div>
                </div>
                <div class="charts-card">
                    <p class="chart-title"> Attendance overview</p>
                    <div id="area-chart"></div>
                </div>
            </div> -->


        </section>
        </section>
    </div>
    <!----------Scripts--------->
    <!---------Apex Charts liberary--------->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.js"></script>
    <script src="./JS/Dashboard.js"></script>

</body>

</html>