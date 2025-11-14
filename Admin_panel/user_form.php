<?php
include("../db.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<link rel="stylesheet" href="./CSS/AdminPanelStyle.css" />
	<title>Registration</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="./CSS/Registration.css">
	<script src="https://smtpjs.com/v3/smtp.js"></script>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<!-- Font Awesome Cdn Link -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
	<script>
		$(document).ready(function () {
			$("#btn").click(function () {
				let role = document.querySelector('input[name="role"]:checked').value;
				let name = $("#name").val();
				let desigination = $("#desg").val();
				let email = $("#email").val();
				let pass = $("#pass").val();
				if (name === "" || email === "" || pass === "") {
					alert("All fields are required!");
					return;
				}


				$.ajax({
					url: "backend.php",
					method: "POST",
					data: {
						name: name,
						desigination: desigination,
						email: email,
						pass: pass,
						role: role
					},
					success: function (res) {
						alert(res);
						if (res === "success") {
							window.location.href = "login.php";
						}
					}
				});

			});
		});

	</script>

</head>

<body>
	<div class="container">

		<?php
		include("sidebar.php");
		?>

		<section class="main">
			<div class="main-top">
				<h1>Attendance</h1>
				<i class="fas fa-user-cog"></i>
			</div>

			<section class="attendance">
				<div class="attendance-list">
					<img class="wave" src="./Images/background.jpg">
					<div class="container">

						<div class="login-content">
							<form method="POST">
								<img src="./Images/avatar.svg">
								<h2 class="title">Welcome</h2>
								<div class="input-div one">
									<div class="i">
										<i class="fas fa-user"></i>
									</div>
									<div class="div">
										<h5>Username</h5>
										<input type="text" id="name" class="input" name="name" required>
									</div>
								</div>
								<div class="input-div one">
									<div class="i">
										<i class="fas fa-user"></i>
									</div>
									<div class="div">
										<h5>desigination</h5>
										<input type="email" id="desg" name="desg" class="input" required>
									</div>
								</div>
								<div class="input-div one">
									<div class="i">
										<i class="fas fa-user"></i>
									</div>
									<div class="div">
										<h5>Email</h5>
										<input type="email" id="email" name="email" class="input" required>
									</div>
								</div>


								<div class="input-div pass">
									<div class="i">
										<i class="fas fa-lock"></i>
									</div>
									<div class="div">
										<h5>Password</h5>
										<input type="password" id="pass" name="password" class="input" required>
									</div>
								</div>
								<div class="input-div pass ">
									<div class="div" style="display:flex;gap:50px; margin-left:30px;">
										<div style="">
											<input type="radio" class="val" value="user" name="role" id="role1">
											<label id="role" for="role1">User</label>
										</div>
										<div style="">
											<input type="radio" class="val" value="admin" name="role" id="role2">
											<label id="role" for="role2">Admin</label>
										</div>
									</div>
								</div>


								<input type="button" class="btn" value="Register" id="btn">
								<a href="./login.php" class="d-block w-100 BtnForm text-decoration-none">
									Do you have an account ? Log In
								</a>
							</form>
						</div>
					</div>


				</div>
			</section>
		</section>
	</div>

	<script src="https://smtpjs.com/v3/smtp.js"></script>
	<script type="text/javascript" src="./JS/register.js"></script>
</body>

</html>