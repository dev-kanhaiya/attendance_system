<html>
<head>
  <title>Profile Page</title>
  <link href="../CSS/profile.css" rel="stylesheet" />
</head>

<body>

  <div class="topnav" id="myTopnav">
    <a href="../HTML/dashboard.php">Home</a>
    
    <a href="../HTML/profile.html"  class="active">Profile</a>
  
   <img class="logo" src="../Images/logo2.gif">
    <a href="javascript:void(0);" class="icon" onclick="myFunction()">
      <i class="fa fa-bars"></i>
    </a>
  </div>

  
  <section class="container">
    <div class="row">
        <div class="my_div card_1">
          <img id="user-img" src="../Images/user_employee.png"/>
                <h2 id="name">Welcome to your profile page</h2>
                <div id="username_"></div>
        </div>
        
        <div class="my_div card_2">
                <div id="username_2">Username: </div>
                <div id="email">Email: </div>
                <div id="address">Address: </div>
                <div id="age">Age: </div>
                <div id="job">Job: </div>
        </div>

        <div class="my_div card_3">
            <h3>Daily Report</h3>

            <div id="attendance_time">Attended at: </div>
            <div id="leaving_time">leaving at: </div>
            <div id="status">status: </div>
        </div>

          <div class="my_div card_4">
            <h3>Monthly Report</h3>
            <div id="attendance_times">Attendance Times: </div>
            <div id="late_times">Late Times: </div>
            <div id="absent_times">Absent Times: </div>
         </div>
    </div>      
</section>
<script src="../JS/profile.js"></script>
</body>

</html>