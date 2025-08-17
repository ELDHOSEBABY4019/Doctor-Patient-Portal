<?php

require('../config/autoload.php'); 
$dao = new DataAccess();
$file = new FileUpload();

// Define the Validator class within this file
class Validator
{
    // Function to validate the POST data
    public function validate($data)
    {
        // Basic validation: Check if all required fields are filled
        foreach ($data as $key => $value) {
            if (empty($value)) {
                return false; // Return false if any field is empty
            }
        }
        return true; // Return true if all fields are filled
    }
}

// Initialize necessary variables and session values
$pid = $_SESSION['pid'];
$did = $_SESSION['did'];
$docid = $_SESSION['docid'];
$cdate = date("Y-m-d");

$validator = new Validator(); // Instantiate the Validator class

if (isset($_POST["btn_booking"]))
{
    // Validate the form data
    if ($validator->validate($_POST)) 
    {       
        $data = array(
            "pid" => $pid,
            "docid" => $docid,
            "slotid" => $_SESSION['slotid'],
            "did" => $did,
            "cdate" => $cdate,
            "adate" => $_SESSION['adate'],
            "price"=>$_SESSION['price']
        );
        
        // Insert booking data into the database
        if ($dao->insert($data, "booking_table"))
        {
            echo "<script>
                    alert('Appointment Booked successfully');
                    window.location.href = 'paymentsuccessful.php'; // Redirect to another page
                  </script>";
        }
        else
        {
            $msg = "Registration failed";
        }         
    }
    else
    {
        echo "<script>alert('Validation failed. Please fill out all required fields.');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
        .rounded {
            border-radius: 1rem;
        }
        .nav-pills .nav-link {
            color: #555;
        }
        .nav-pills .nav-link.active {
            color: white;
        }
        input[type="radio"] {
            margin-right: 5px;
        }
        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <!-- For demo purpose -->
        <div class="row mb-4">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-6">Payment</h1>
            </div>
        </div>
        <!-- End -->
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <div class="bg-white shadow-sm pt-4 pl-2 pr-2 pb-2">
                            <!-- Credit card form tabs -->
                            <ul role="tablist" class="nav bg-light nav-pills rounded nav-fill mb-3">
                                <li class="nav-item"> 
                                    <a data-toggle="pill" href="#credit-card" class="nav-link active ">
                                        <i class="fas fa-credit-card mr-2"></i> Credit Card 
                                    </a> 
                                </li>
                                <li class="nav-item"> 
                                    <a data-toggle="pill" href="#net-banking" class="nav-link ">
                                        <i class="fas fa-mobile-alt mr-2"></i> Net Banking 
                                    </a> 
                                </li>
                            </ul>
                        </div>
                        <!-- End -->
                        <!-- Credit card form content -->
                        <div class="tab-content">
                            <!-- credit card info-->
                            <div id="credit-card" class="tab-pane fade show active pt-3">
                                <form role="form" action="" method="POST">
                                    <div class="form-group">
                                        <label for="username">
                                            <h6>Card Owner</h6>
                                        </label>
                                        <input type="text" name="username" placeholder="Card Owner Name" required class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="cardNumber">
                                            <h6>Card number</h6>
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="cardNumber" placeholder="Valid card number" class="form-control" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text text-muted">
                                                    <i class="fab fa-cc-visa mx-1"></i>
                                                    <i class="fab fa-cc-mastercard mx-1"></i>
                                                    <i class="fab fa-cc-amex mx-1"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-8">
                                            <div class="form-group">
                                                <label>
                                                    <h6>Expiration Date</h6>
                                                </label>
                                                <div class="input-group">
                                                    <input type="number" placeholder="MM" name="expiryMonth" class="form-control" required>
                                                    <input type="number" placeholder="YY" name="expiryYear" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group mb-4">
                                                <label data-toggle="tooltip" title="Three digit CV code on the back of your card">
                                                    <h6>CVV <i class="fa fa-question-circle d-inline"></i></h6>
                                                </label>
                                                <input type="text" name="cvv" required class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <input type="submit" value="Confirm Payment" class="subscribe btn btn-primary btn-block shadow-sm" name="btn_booking">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- End -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        })
    </script>
</body>
</html>
