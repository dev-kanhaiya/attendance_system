<?php include('../db.php');
$id = $_GET['id'];
$que = mysqli_query($conn, "SELECT * FROM daily_work d inner join users u on u.user_id=d.user_id WHERE d.id=$id");
$data = mysqli_fetch_assoc($que);


if (isset($_POST['hel'])) {
    $des = $_POST['des'];
    $time = $_POST['time'];
    $update_sql = mysqli_query($conn, "UPDATE daily_work SET time=$time, description= '$des' WHERE id=$id");
    header("Location:daily_work.php");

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
                <h3>Update Work</h3>


                <div class="card">
                    <!-- <h5 class="text-center mb-4">Powering world-class companies</h5> -->
                    <form class="form-card" method="post">
                        <div class="row justify-content-between text-left">
                            <div class="form-group col-sm-6 flex-column d-flex"> <label
                                    class="form-control-label px-3">Name<span class="text-danger"> </span></label>
                                <input type="text" id="fname" name="fname" placeholder="Enter your first name"
                                    onblur="validate(1)" value="<?php echo $data['name'] ?>" readonly>
                            </div>
                            <div class="form-group col-sm-6 flex-column d-flex"> <label
                                    class="form-control-label px-3">E-mail<span class="text-danger"> </span></label>
                                <input type="text" id="lname" name="lname" placeholder="Enter your E-mail"
                                    onblur="validate(2)" value="<?php echo $data['email'] ?>" readonly>
                            </div>
                        </div>
                        <div class="row justify-content-between text-left">
                            <div class="form-group col-sm-6 flex-column d-flex">
                                <label class="form-control-label px-3">description
                                    <span class="text-danger">
                                        *</span>
                                </label>
                                <input type="text" id="email" name="des" placeholder="Enter your description"
                                    onblur="validate(3)" value="<?php echo $data['description'] ?>">
                            </div>
                            <div class="form-group col-sm-6 flex-column d-flex">
                                <label class="form-control-label px-3">Date<span class="text-danger">
                                    </span>
                                </label>
                                <input type="text" id="mob" name="mob" placeholder="Enter your date"
                                    onblur="validate(4)" value="<?php echo $data['date'] ?>" readonly>
                            </div>
                        </div>
                        <div class="row justify-content-between text-left">
                            <div class="form-group col-sm-6 flex-column d-flex"> <label
                                    class="form-control-label px-3">Time<span class="text-danger"> *</span></label>
                                <input type="text" id="job" name="time" placeholder="Enter your time "
                                    onblur="validate(5)" value="<?php echo $data['time'] ?>">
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