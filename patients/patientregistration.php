<!DOCTYPE html>
<html lang="en">

<head>
    <title>Register</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--===============================================================================================-->
    <link rel="icon" type="image/png" href="login/images/icons/favicon.ico" />
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/animate/animate.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/css-hamburgers/hamburgers.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/animsition/css/animsition.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/select2/select2.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/daterangepicker/daterangepicker.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/css/util.css">
    <link rel="stylesheet" type="text/css" href="login/css/main.css">
    <!--===============================================================================================-->
</head>

<body>
    <?php require('../config/autoload.php'); ?>
    <?php
    $dao = new DataAccess();

    $elements = array(
        "fname" => "",
        "lname" => "",
        "dob" => "",
        "gender" => "",
        "email" => "",
        "phno" => "",
        "addr" => "",
        "pwrd" => "",
        "cpwrd" => "",
    );

    $form = new FormAssist($elements, $_POST);

    $labels = array(
        'fname' => "First Name",
        'lname' => "Last Name",
        'dob' => "Date of Birth",
        'gender' => "Gender",
        'email' => "already used",
        'phno' => "Already used",
        'addr' => "Address",
        'pwrd' => "Enter password",
        'cpwrd' => "Re enter password"


    );


    $rules = array(
        "fname" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
        "lname" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
        "dob" => array("required" => true),
        "gender" => array("required" => true, "exist" => array("m", "f", "o")),
        "email" => array("required" => true, "minlength" => 3, "email" => true, "unique" => array("field" => "email", "table" => "patient_table")),
        "phno" => array("required" => true, "minlength" => 10, "maxlength" => 10, "integeronly" => true, "unique" => array("field" => "phno", "table" => "patient_table")),
        "addr" => array("required" => true, "minlength" => 10, "maxlength" => 100),
        "pwrd" => array("required" => true, "minlength" => 3, "maxlength" => 50),
        "cpwrd" => array("required" => true, "compare" => array("comparewith" => "pwrd", "operator" => "=")),
    );

    $validator = new FormValidator($rules, $labels);

    // if (isset($_POST['btn_insert'])) {
    //     if ($validator->validate($_POST)) {
    //         $data = array(
    //             'fname' => $_POST['fname'],
    //             'lname' => $_POST['lname'],
    //             'dob' => $_POST['dob'],
    //             'gender' => $_POST['gender'],
    //             'email' => $_POST['email'],
    //             'phno' => $_POST['phno'],
    //             'addr' => $_POST['addr'],
    //             'pwrd' => $_POST['pwrd']
    //         );
    
    //         if ($dao->insert($data, "patient_table")) {
    //             echo "<script> alert('New record created successfully');</script> ";
    //         } else {
    //             //$msg = "Registration failed";
    //             echo "<script> alert('Registration Failed');</script> ";
    //         }
    //     }
    // }
    if (isset($_POST['btn_insert'])) {
        if ($validator->validate($_POST)) {
            $data = array(
                'fname' => $_POST['fname'],
                'lname' => $_POST['lname'],
                'dob' => $_POST['dob'],
                'gender' => $_POST['gender'],
                'email' => $_POST['email'],
                'phno' => $_POST['phno'],
                'addr' => $_POST['addr'],
                'pwrd' => password_hash($_POST['pwrd'], PASSWORD_BCRYPT) // Secure password
            );

            if ($dao->insert($data, "patient_table")) {
                echo "<script> alert('Account Creation Successful');</script>";
            } else {
                echo "<script> alert('Registration Failed');</script>";
                //error_log("Database Insert Error: " . print_r($dao->errorInfo(), true));
            }



            ?>
            <span style="color:red;"><?php //echo $msg; ?></span>

            <?php
        }
    }
    ?>

    <div class="limiter">
        <div class="container-login100">
            <div class="wrap-login100">
                <form method="POST" class="login100-form validate-form">
                    <span class="login100-form-title p-b-34">
                        Account Registration
                    </span>

                    <!-- First Name Field -->
                    <div class="wrap-input100 rs1-wrap-input100 validate-input m-b-20" data-validate="Enter first name">
                        <input id="fname" class="input100" type="text" name="fname" placeholder="First Name" required>
                        <span class="focus-input100"></span>
                    </div>
                    <?= $validator->error('fname'); ?>
                    <!-- Last Name Field -->
                    <div class="wrap-input100 rs1-wrap-input100 validate-input m-b-20" data-validate="Enter last name">
                        <input id="lname" class="input100" type="text" name="lname" placeholder="Last Name" required>
                        <span class="focus-input100"></span>
                    </div>
                    <?= $validator->error('lname'); ?>
                    <!-- Date of Birth Field -->
                    <label for="dob" style="margin-right: 10px;">Date of Birth:</label>
                    <div class="wrap-input100 validate-input m-b-20" data-validate="Enter date of birth">
                        <input id="dob" class="input100" type="date" name="dob" max="<?= date('Y-m-d'); ?>"
                            placeholder="Date of Birth" required>
                        <span class="focus-input100"></span>
                    </div>
                    <?= $validator->error('dob'); ?>
                    <!-- Gender Radio Buttons -->
                    <div class="wrap-input100 validate-input m-b-20">
                        <label for="gender" style="margin-right: 10px;">Gender:</label>

                        <input id="male" type="radio" name="gender" value="m" style="margin-right: 5px;">
                        <label for="male" style="margin-right: 20px;">Male</label>

                        <input id="female" type="radio" name="gender" value="f" style="margin-right: 5px;">
                        <label for="female" style="margin-right: 20px;">Female</label>

                        <input id="other" type="radio" name="gender" value="o" style="margin-right: 5px;">
                        <label for="other" style="margin-right: 20px;">Other</label>
                    </div>
                    <?= $validator->error('gender'); ?>
                    <!-- Email Field -->
                    <div class="wrap-input100 rs2-wrap-input100 validate-input m-b-20" data-validate="Enter email">
                        <input id="email" class="input100" type="text" name="email" placeholder="Email" required>                        
                        <span class="focus-input100"></span>
                    </div>
                    <?= $validator->error('email'); ?>
                    <!-- Phone Number Field -->
                    <div class="wrap-input100 rs2-wrap-input100 validate-input m-b-20"
                        data-validate="Enter phone number">
                        <input id="phno" class="input100" type="text" name="phno" placeholder="Phone No." required>
                        
                        <span class="focus-input100"></span>
                    </div>
                    <?= $validator->error('phno'); ?>
                    <!-- Address Text Area -->
                    <div class="wrap-input100 validate-input m-b-20" data-validate="Enter your address">
                        <textarea id="addr" class="input100" name="addr" rows="4" placeholder="Enter your address"
                            required></textarea>
                        <span class="focus-input100"></span>
                    </div>
                    <?= $validator->error('addr'); ?>
                    <!-- Password Field -->
                    <div class="wrap-input100 rs1-wrap-input100 validate-input m-b-20" data-validate="Enter password"
                        required>
                        <input id="pwrd" class="input100" type="password" name="pwrd" placeholder="Password" required>
                        <span class="focus-input100"></span>
                    </div>
                    <?= $validator->error('pwrd'); ?>
                    <!-- Confirm Password Field -->
                    <div class="wrap-input100 rs2-wrap-input100 validate-input m-b-20" data-validate="Confirm password"
                        required>
                        <input id="confirm_pwrd" class="input100" type="password" name="cpwrd"
                            placeholder="Confirm Password" required>
                        <span class="focus-input100"></span>
                    </div>
                    <?= $validator->error('cpwrd'); ?>
                    <!-- Error Message -->
                    <?php if (isset($msg)) { ?>
                        <div class="alert alert-danger"><?php //echo $msg; ?></div>
                    <?php } ?>

                    <!-- Register Button -->
                    <div class="container-login100-form-btn">
                        <!-- <button class="login100-form-btn" name="register" type="submit">
                            Register
                        </button> -->
                        <button type="submit" class="login100-form-btn" name="btn_insert"
                            style="background-color: blue; color: white;">REGISTER</button>
                    </div>

                    <!-- Sign-in Link -->
                    <div class="w-full text-center p-t-27 p-b-239">
                        <span class="txt1">
                            Already have an account?
                        </span>

                        <a href="patientlogin.php" class="txt2">
                            Sign in here
                        </a>
                    </div>
                </form>

                <div class="login100-more" style="background-image: url('login/images/about.jpg');"></div>
            </div>
        </div>
    </div>

    <div id="dropDownSelect1"></div>

    <!--===============================================================================================-->
    <script src="vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="login/vendor/animsition/js/animsition.min.js"></script>
    <script src="login/vendor/bootstrap/js/popper.js"></script>
    <script src="login/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="login/vendor/select2/select2.min.js"></script>
    <script src="login/vendor/daterangepicker/moment.min.js"></script>
    <script src="login/vendor/daterangepicker/daterangepicker.js"></script>
    <script src="login/vendor/countdowntime/countdowntime.js"></script>
    <script src="login/js/main.js"></script>

</body>

</html>