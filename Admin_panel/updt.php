<?php
include("../db.php");
session_start();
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
    </style>
</head>

<body>
    <div class="container">
        <?php
        include("sidebar.php");
        $id = $_SESSION['user_id'];
        $q = mysqli_query($conn, "SELECT * FROM users WHERE user_id=$id");
        $data = mysqli_fetch_assoc($q);
        ?>
        <section class="main">
            <div class="wrapper">
                <div class="title-text">
                    <div class="title login">Update Information</div>

                </div>
                <div class="form-container">

                    <div class="form-inner">
                        <form class="login" method="POST">

                            <div class="field">
                                <h5>name <span style="color: red;">*Can not change this</span></h5>
                                <input type="text" placeholder="user name" id="name" name="name"
                                    value="<?php echo $data['name'] ?>" readonly>
                            </div><br>
                            <div class="field">
                                <h5>Desigination<span style="color: red;">*Can not change this</span></h5>
                                <input type="text" id="desg" name="desg" placeholder="desigination"
                                    value="<?php echo $data['desigination'] ?>" readonly>

                            </div><br>

                            <div class="field">
                                <h5>Email <span style="color: red;">*Can not change this</span></h5>
                                <input type="text" id="email" name="email" placeholder="Email Address"
                                    value="<?php echo $data['email'] ?>" readonly>

                            </div><br>
                            <div class="field">
                                <h5>Password</h5>
                                <input type="text" id="password" name="password" placeholder="Password" value=""
                                    required>
                            </div><br>
                            <div class="field">
                                <h5>Profile photo</h5>
                                <input type="file" id="img" name="password" placeholder="Password" value="" required>
                            </div>
                            <br>


                            <div class="">
                                <div class="btn-layer"></div>
                                <input type="button" class="btn btn-primary" id="btn" value="submit"
                                    style="width:10%; background-color:green;color:white;font-size:19px;margin-top:20px;">
                                    <input type="button" class="btn btn-primary" id="Cancel" value="Cancel"
									style="width:10%; background-color:red;color:white;font-size:19px;margin-top:20px;">
                                </div>
                        </form>

                    </div>
                </div>
            </div>

        </section>
    </div>
    <script src="https://smtpjs.com/v3/smtp.js"></script>
    <script type="text/javascript" src="./JS/register.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // console.log(<?php echo $id ?>);
        $('#Cancel').click(()=>{
				window.location.href="index.php";
			});
        $('#btn').click(() => {
            let uid = <?php echo $id ?>;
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
                    url: "../insert.php",
                    method: "post",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: (ret) => {
                        if (ret == "Details Changed") {
                            alert(ret + " Please log-In again");
                            window.location.href = 'logout.php';
                        } else {
                            alert(ret);
                        }
                    }
                });
            }



        });
    </script>
    <script>
        const optionMenu = document.querySelector(".select-menu"),
            selectBtn = optionMenu.querySelector(".select-btn"),
            options = optionMenu.querySelectorAll(".option"),
            sBtn_text = optionMenu.querySelector(".sBtn-text");
        selectBtn.addEventListener("click", () => optionMenu.classList.toggle("active"));
        options.forEach(option => {
            option.addEventListener("click", () => {
                let selectedOption = option.querySelector(".option-text").innerText;
                sBtn_text.innerText = selectedOption;
                optionMenu.classList.remove("active");
            });
        });
    </script>
</body>

</html>