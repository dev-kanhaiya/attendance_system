<?php
include("../db.php");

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

		include("sidebar.php")
			?>


		<section class="main">
			<div class="wrapper">
				<div class="title-text">
					<div class="title login">Add Employees</div>

				</div>
				<div class="form-container ">

					<div class="form-inner ">
						<form class="login col-md-8" method="POST">

							<div class="field ">
								<h5>Username</h5>
								<input type="text" placeholder="user name" id="name" name="name" required>

							</div><br>
							<div class="field">
								<h5>Desigination</h5>
								<input type="text" id="desg" name="desg" placeholder="desigination" required>

							</div><br>

							<div class="field">
								<h5>Email</h5>
								<input type="text" id="email" name="email" placeholder="Email Address" required>

							</div><br>
							<div class="field">
								<h5>Password</h5>
								<input type="password" id="pass" name="password" placeholder="Password" required>
							</div><br>
							<br>
							<div class="input-div pass ">
								<div class="div" style="display:flex;gap:50px; margin-left:10px;">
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
		$(document).ready(function () {
			$('#Cancel').click(()=>{
				window.location.href="index.php";
			});
			$("#btn").click(function () {
				// alert();
				let role = $('input[name="role"]:checked').val();
				let name = $("#name").val();
				let desigination = $("#desg").val();
				let email = $("#email").val();
				let pass = $("#pass").val();
				console.log(role);

				if (name == "" || email == "" || pass == "" || role == "" || desigination == "" || role == undefined) {
					alert("All fields are required!");

				}
				else {

					$.ajax({
						url: "backend.php",
						method: "POST",
						data: {
							name: name,
							desigination: desigination,
							email: email,
							pass: pass,
							role: role,
							con: "register"
						},
						success: function (res) {
							if (res == "success") {
								alert("success");
								window.location.reload();
							} else {
								alert(res);
							}

						}
					});
				}

			});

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