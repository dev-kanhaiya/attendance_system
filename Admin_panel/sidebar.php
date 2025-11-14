<?php

// echo $_SESSION['user_role'];
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if ($_SESSION['user_role'] != "admin") {
    header("Location: ../login.php");
}
if ($_SESSION['user_name'] == "") {
    header("Location: ../login.php");
    exit();
}

?>
<nav>
    <?php #echo $_SESSION['user_name']; ?>
    <ul>
        <li>
            <a href="index.php">
                <i class="fas fa-home"></i>
                <span class="nav-item" style="font-size: 30px;">Welcome</span>
            </a>
        </li>
        <li>
            <a href="./index.php">
                <i class="fas fa-tachometer-alt"></i>
                <span class="nav-item">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="./attendance.php">
                <i class="fas fa-user-check"></i>
                <span class="nav-item">Attendance</span>
            </a>
        </li>
        <li>
            <a href="./register.php">
                <i class="fas fa-user-plus"></i>
                <span class="nav-item">Add New Employee</span>
            </a>
        </li>
        <li>
            <a href="./daily_work.php">
                <i class="fas fa-tasks"></i>
                <span class="nav-item">Emp Daily Work</span>
            </a>
        </li>

        <!-- <li onclick="logout()">
        <a class="logout">
            <i class="fas fa-sign-out-alt"></i>
            <span class="nav-item">Log out</span>
        </a>
    </li> -->
    </ul>

</nav>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<script>
    function logout() {

        $.ajax({
            url: "../logout.php",
            method: "post",
            success: (ret) => {
                if (ret) {
                    window.location.reload();
                } else {
                    alert('hello');
                }
            }
        });
    }
</script>