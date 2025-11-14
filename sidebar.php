<?php
session_start();
if ($_SESSION['user_role'] != "user") {
  header("Location: login.php");
}
if ($_SESSION['user_name'] == "") {
  header("Location: login.php");
  exit();
} ?>

<head>
  <style>
    * {
      color: white;
    }
    .navbar {
      box-shadow: 5px 5px 15px rgba(208, 7, 7, 0.3);

    }
    .nav{
      position: fixed;
    }
    .nav li{
      margin-left: 0px;
    }
    .navbar-menu-wrapper{
      background-color: ;
    }
    
    .myimg
    {
      width:75px;
    }
    .sidebar{
      box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.3);
            }
    .active {
        > .nav-link {
          background:#BAD7E9 !important;
        
          width:100%;
        
          position: relative;
          &:before {
            content: "";
            width: 3px;
            height: 100%;
            background:#BAD7E9 !important;
            background: theme-color(primary);
            display: inline-block;
            position: absolute;
            left: 0;
            top: 0;
          }
          .menu-title {
            color: $sidebar-dark-menu-active-color;        
          }
          li {
            color: #ffffff;
          }
        }
      }
      .nav-link:hover
      {
        background: #A0C4DA !important;
      }
      .preview-item:hover{
        background: #A0C4DA !important;

      }
      
       .menu-items .nav-link  {
        /* background: #A0C4DA !important; */
        background-color: transparent;

        width:235px;
        margin-top:1px;
        /* border:2px solid black; */
      }
      ..nav-link:hover{
        background-color: transparent;
      }
      .menu-items:hover >.nav-link  {
        background: #6B94AD !important;
        
      } */
      .menu-items:hover{
        /* background: #A0C4DA !important */
        background-color: transparent;
      }
.nav-item:hover{
  background-color: transparent;

}
.menu-title:hover{
  background-color: transparent;

}
.menu-items:hover  {
  background-color: transparent;
  

}
.menu-items .hover-op:hover {
    opacity: 0.4; /* Reduces opacity to 70% when hovered */
}

        

      
     
  </style>
  <!-- Required meta tags -->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>M-Tec</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css" />
  <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css" />
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="assets/vendors/jvectormap/jquery-jvectormap.css" />
  <link rel="stylesheet" href="assets/vendors/flag-icon-css/css/flag-icon.min.css" />
  <link rel="stylesheet" href="assets/vendors/owl-carousel-2/owl.carousel.min.css" />
  <link rel="stylesheet" href="assets/vendors/owl-carousel-2/owl.theme.default.min.css" />
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <!-- endinject -->
  <!-- Layout styles -->
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

  <!-- End layout styles -->
  <link rel="shortcut icon" href="assets/images/favicon.png" />
</head>
      
<nav class="navbar p-0 fixed-top d-flex flex-row" style="background-color:#BAD7E9;color:black;">

  <div class="navbar-brand-wrapper d-none d-lg-none align-items-center justify-content-center">
    <a class="navbar-brand brand-logo-mini" href="index.html"><img src="assets/images/logo-mini.svg" alt="logo" /></a>
  </div>
  <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
    <!-- <button class="navbar-toggler navbar-toggler align-self-center"  data-toggle="minimize"> -->
      <!-- <span class="mdi mdi-menu " style="color:black; font-size: 30px;"></span> -->
    </button>

    <ul class="navbar-nav navbar-nav-right" >


      <li class="nav-item dropdown"  style="background-color:#BAD7E9;color:black;">
        <a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
          <div class="navbar-profile"  style="background-color:#BAD7E9;color:black;">
            <img class="img-xs rounded-circle" src="<?php $img;
            if ($_SESSION['user_img'] == "") {
              $img = 'assets/images/faces/face15.jpg';
            } else {
              $img = $_SESSION['user_img'];
            }
            echo $img; ?>" alt="" />
            <p class="mb-0 d-none d-sm-block navbar-profile-name"  style="color:black;">
              <?php echo $_SESSION['user_name'] ?>
            </p>
            <i class="mdi mdi-menu-down d-none d-sm-block"></i>
          </div>
        </a>
        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="profileDropdown" style="background-color:#BAD7E9;color:black;border-radius:25px;">
          <h6 class="p-3 mb-0" style="color:black;">Profile</h6>
          <div class="dropdown-divider
          "></div>
          <a class="dropdown-item preview-item" href="account_setting.php">
            <div class="preview-thumbnail" >
              <div class="preview-icon ">
                <i class="mdi mdi-settings text-success"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject mb-1"  style="color:black;">Account Settings</p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item preview-item" onclick="logout()">
            <div class="preview-thumbnail">
              <div class="preview-icon ">
                <i class="mdi mdi-logout text-danger"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject mb-1"  style="color:black;">Log out</p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <!-- <p class="p-3 mb-0 text-center">Advanced settings</p> -->
        </div>
      </li>
    </ul>
    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
      data-toggle="offcanvas" style="margin-left:65%;">
      <span class="mdi mdi-format-line-spacing" style="color:black"></span>
    </button>
  </div>
</nav>
<nav class="sidebar sidebar-offcanvas" id="sidebar"  style="background-color:white;color:black;">
  <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top"  style="background-color:white;color:black;">
   <img src="index.png"class="img-fluid myimg" alt="">
    <!-- <a class=" sidebar-brand brand-logo" href="index.html"><img src="assets/images/logo.svg" alt="logo" /></a> -->
    <!-- <a class="sidebar-brand brand-logo-mini" href="index.html"><img src="assets/images/logo-mini.svg" alt="logo" /></a> -->
  </div>
  <ul class="nav" >
    <li class="nav-item profile" >
      <div class="profile-desc my-3">
        <div class="profile-pic">
          <div class="count-indicator">
            <img class="img-xs rounded-circle" src="<?php $img;
            if ($_SESSION['user_img'] == "") {
              $img = 'assets/images/faces/face15.jpg';
            } else {
              $img = $_SESSION['user_img'];
            }
            echo $img; ?>" alt="" />
            <span class="count bg-success"></span>
          </div>
          <div class="profile-name">
            <span style="color:black;">Welcome</span>
            <h5 class="mb-0 font-weight-normal" style="color:black;"><?php echo $_SESSION['user_name'] ?></h5>
          </div>
        </div>
        <!-- <a href="#" id="profile-dropdown" data-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></a> -->
        <!-- <div class="dropdown-menu dropdown-menu-right sidebar-dropdown preview-list" aria-labelledby="profile-dropdown">
          <a href="#" class="dropdown-item preview-item">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-settings text-primary"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject ellipsis mb-1 text-small">
                Account settings
              </p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item preview-item">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-onepassword text-info"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject ellipsis mb-1 text-small">
                Change Password
              </p>
            </div>
          </a>

        </div> -->
      </div>
    </li>
    <li class="nav-item nav-category">
      <span class="nav-link1" style="color:grey;">Navigation</span>
    </li>
    <li class="nav-item menu-items ">
      <a class="nav-link" href="index.php">
        <span class="menu-icon">
          <i class="mdi mdi-speedometer"></i>
        </span>
        <span class="menu-title" style="color:black">Dashboard</span>
      </a>
    </li>

    <!-- <li class="nav-item menu-items">
      <a class="nav-link" href="basic_elements.php">
        <span class="menu-icon">
          <i class="mdi mdi-playlist-play"></i>
        </span>
        <span class="menu-title">Form Elements</span>
      </a>
    </li> -->
    <li class="nav-item menu-items">
      <a class="nav-link" href="daily_task.php">
        <span class="menu-icon">
          <i class="mdi mdi-table-large"></i>
        </span>
        <span class="menu-title" style="color:black">Daily Task</span>
      </a>
    </li>


    <!-- <li class="nav-item menu-items">
      <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
        <span class="menu-icon">
          <i class="mdi mdi-security"></i>
        </span>
        <span class="menu-title">User Pages</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="auth">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link" href="pages/samples/blank-page.html">
              Blank Page
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pages/samples/error-404.html"> 404 </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pages/samples/error-500.html"> 500 </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pages/samples/login.html"> Login </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pages/samples/register.html">
              Register
            </a>
          </li>
        </ul>
      </div>
    </li> -->
    <!-- <li class="nav-item menu-items">
      <a class="nav-link" href="http://www.bootstrapdash.com/demo/corona-free/jquery/documentation/documentation.html">
        <span class="menu-icon">
          <i class="mdi mdi-file-document-box"></i>
        </span>
        <span class="menu-title">Documentation</span>
      </a>
    </li> -->
  </ul>
</nav>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
  function logout() {
    // alert('hello');

    $.ajax({
      url: "Admin_panel/logout.php",
      method: "post",
      success: (ret) => {

        if (ret) {
          window.location.reload();
        } else {
          alert(ret);
        }
      }
    });
  }
</script>