<?php include('../db.php');
$id = $_GET['id'];
$que = mysqli_query($conn, "SELECT * FROM attendance a inner join users u on u.user_id=a.user_id WHERE a.user_id=$id");
$data = mysqli_fetch_assoc($que);
// print_r($data);
$aid=$data['id'];

if (isset($_POST['hel'])) {
    $checkin = $_POST['check-in'];
    $checkout = $_POST['check-out'];

    $start_seconds = strtotime($checkin);
    $stop_seconds = strtotime($checkout);
    // Calculate the difference
    $diff_seconds = $stop_seconds - $start_seconds;
    // Convert seconds to hours, minutes, and seconds
    $hours = $diff_seconds / 3600;

    $update_sql = mysqli_query($conn, "UPDATE attendance SET checkout_time='$checkout',  total_hours= $hours WHERE id=$aid");
    // echo "UPDATE attendance SET checkout_time=$checkout,  total_hours= $hours WHERE id=$aid";
    // die;
    header("Location:attendance.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js">
    <title>Document</title>
    <style>
        body {
            color: #000;
            overflow-x: hidden;
            height: 100%;
            background-color: rgba(136, 136, 136, 0.2);
            /* background-image: url("https://i.imgur.com/GMmCQHC.png"); */
            background-repeat: no-repeat;
            background-size: 100% 100%
        }

        .card {
            padding: 30px 40px;
            margin-top: 60px;
            margin-bottom: 60px;
            border: none !important;
            box-shadow: 0 12px 12px 0 rgba(0, 0, 0, 0.2)
        }

        .blue-text {
            color: #00BCD4
        }

        .form-control-label {
            margin-bottom: 0
        }

        input,
        textarea,
        button {
            padding: 8px 15px;
            border-radius: 5px !important;
            margin: 5px 0px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            font-size: 18px !important;
            font-weight: 300
        }

        input:focus,
        textarea:focus {
            -moz-box-shadow: none !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            border: 1px solid #00BCD4;
            outline-width: 0;
            font-weight: 400
        }

        .btn-block {
            text-transform: uppercase;
            font-size: 15px !important;
            font-weight: 400;
            height: 43px;
            cursor: pointer
        }

        .btn-block:hover {
            color: #fff !important
        }

        button:focus {
            -moz-box-shadow: none !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            outline-width: 0
        }
    </style>
</head>

<body>
    <div class="container-fluid px-1 py-5 mx-auto">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-7 col-lg-8 col-md-9 col-11 text-center">
                <h3>Update Shift</h3>


                <div class="card">
                    <!-- <h5 class="text-center mb-4">Powering world-class companies</h5> -->
                    <form class="form-card" method="post">
                        <div class="row justify-content-between text-left">
                            <div class="form-group col-sm-6 flex-column d-flex"> <label
                                    class="form-control-label px-3">Name<span class="text-danger"> *This Can Not Be Change. </span></label>
                                <input type="text" id="fname" name="" placeholder="Enter your first name"
                                    onblur="validate(1)" value="<?php echo $data['name'] ?>" readonly>
                            </div>
                            <div class="form-group col-sm-6 flex-column d-flex"> <label
                                    class="form-control-label px-3">E-mail<span class="text-danger"> *This Can Not Be Change.</span></label>
                                <input type="text" id="lname" name="" placeholder="Enter your E-mail"
                                    onblur="validate(2)" value="<?php echo $data['email'] ?>" readonly>
                            </div>
                        </div>
                        <div class="row justify-content-between text-left">
                            <div class="form-group col-sm-6 flex-column d-flex">
                                <label class="form-control-label px-3">check-In Time
                                    <span class="text-danger">
                                        *</span>
                                </label>
                                <input type="time" name="check-in" placeholder="Enter your description"
                                    onblur="validate(3)" value="<?php echo $data['checkin_time'] ?>" >
                            </div>
                            <div class="form-group col-sm-6 flex-column d-flex">
                                <label class="form-control-label px-3">check-Out_time
                                    <span class="text-danger">
                                        *</span>
                                </label>
                                <input type="time" id="email" name="check-out" placeholder="Enter your description"
                                    onblur="validate(3)" value="<?php echo $data['checkout_time'] ?>">
                            </div>
                            
                            <div class="form-group col-sm-6 flex-column d-flex">
                                <label class="form-control-label px-3">Date<span class="text-danger">
                                *This Can Not Be Change.</span>
                                </label>
                                <input type="text" id="mob" name="" placeholder="Enter your date"
                                    onblur="validate(4)" value="<?php echo $data['date'] ?>" readonly>
                            </div>
                        </div>
                        

                        <div class="row justify-content-end">
                            <div class="form-group col-sm-6"> <input type="submit" class="btn-block btn-primary"
                                    name="hel" value="Update"> </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>