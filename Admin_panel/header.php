<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();

}
if ($_SESSION['user_name'] == "") {
    header("Location: ../login.php");
    exit();
}
?>
<link rel="stylesheet" href="./CSS/DashboardStyle.css" />
<div class="main-top">

    <i class="fas fa-user-cog profile-container" id="icon">&nbsp<?php echo $_SESSION['user_name']; ?></i>
    <div class="dropdown" id="dropdownMenu" style="z-index:1;">
        <ul>
            <li id="account">Account Manage</li>
            <li id="logout">Logout</li>
        </ul>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.js"></script>
<script src="./JS/Dashboard.js"></script>
<script>
    $(document).ready(function () {
        $("#icon").click(function () {
            $("#dropdownMenu").toggle();
        });

        // Close dropdown if clicked outside
        $(document).click(function (event) {
            if (!$(event.target).closest(".profile-container").length) {
                $("#dropdownMenu").hide();
            }
        });

        // Add functionality to buttons

        $("#logout").click(function () {
            $.ajax({
                url: "logout.php",
                method: "post",
                success: (ret) => {
                    if (ret) {
                        window.location.reload();
                    } else {
                        alert('hello');
                    }
                }
            });
        });

        $('#account').click(() => {
            window.location.href = 'updt.php';
        })
    });
</script>