<?php
ob_start();  // Start output buffering
require('../config/autoload.php');
include("header1.php");
include("dbcon.php");

$dao = new DataAccess();
$file = new FileUpload();

$elements = array("slotid" => "", "adate" => "");

$form = new FormAssist($elements, $_POST);

$labels = array(
    'slotid' => "Select your slot",
    'adate' => "Select your appointment date",
);

$docid = $_GET['id'];
$cdate = date("Y-m-d");  // Corrected line


//session variables
$pid = $_SESSION['pid'];
$did = $_SESSION['did'];
$_SESSION['docid'] = $docid;
$_SESSION['cdate'] = $cdate;

$q = 'SELECT * FROM doc_table WHERE docid =' . $_SESSION['docid'];
$info = $dao->query($q);
$item = $info[0];


$_SESSION['price'] = $item["fees"];//PRICE SESSION




$rules = array(
    "slotid" => array("required" => true),

    "adate" => array("required" => true, 'date' => array('from' => '+1 days', 'to' => '+7 days')),
    //'date'=>array('from'=>'-5 days 12 am','to'=>'today')
);

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_booking"]))  // Changed to btn_booking
{
    if ($validator->validate($_POST)) {


        $_SESSION['adate'] = $_POST['adate'];
        $_SESSION['slotid'] = $_POST['slotid'];

        $adate = $_POST['adate'];

        //$q = 'SELECT * FROM booking_table WHERE adate="' . $_POST['adate'] . '" AND slotid="' . $_POST['slotid'] . '" AND docid="' . $_SESSION['docid'] . '"';

        $result = mysqli_query($conn, $q);

        $day = date('D', $timestamp);

        echo $day;
        if ($day == 'Sun') {
            // If the selected day is Sunday, show an alert and redirect
            echo "<script> alert('Sorry, Sunday is a holiday. Please select another day.');</script>";
            echo "<script>location.href = 'bookingpart1.php?id=$docid'</script>";
        } else {
            // Check if the doctor is on leave for the selected date
            $sql1 = "SELECT docid FROM doc_leave_table WHERE docid=$docid AND '$adate' BETWEEN fdate AND tdate";
            $result1 = $conn->query($sql1);  // Use a different variable for the result of this query

            if ($result1->num_rows > 0) {
                // If doctor is on leave, show an alert and redirect
                echo "<script> alert('Sorry, the doctor is on leave. Please select another day.');</script>";
                echo "<script>location.href = 'bookingpart1.php?id=$docid'</script>";
            } else {
                // Check if the slot is already booked
                //$sql2 = "SELECT * FROM bookings WHERE docid=$docid AND booking_date='$adate'"; // Assuming there is a bookings table
                $sql2 = 'SELECT * FROM booking_table WHERE adate="' . $_POST['adate'] . '" AND slotid="' . $_POST['slotid'] . '" AND docid="' . $_SESSION['docid'] . '"';
                $result2 = $conn->query($sql2);

                if ($result2->num_rows > 0) {
                    // If the slot is already booked, show an alert
                    echo "<script>alert('This slot is already booked!')</script>";
                } else {
                    // Redirect to payment page
                    header("Location: payment.php");
                    exit();
                }
            }
        }

        ob_end_flush();
        ?>
        <span style="color:red;"><?php //echo $msg; ?></span>
        <?php
    } else {
        echo $file->errors();
    }
}

?>

<html>

<head>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .centered-form {
            min-height: 100vh;
            /* Ensures the form takes up full screen height */
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h2>Appointment Booking</h2>
                    <?php

                    $cid = $docid;
                     $q = "select * from doc_table,dept where doc_table.status=1 and doc_table.did=dept.did and docid=" . $cid;


        

                    $info = $dao->query($q);
                    //$info = $dao->query($q);
                    $item = $info[0];
                            ?>

                            <!-- Doctor Details Displaying card -->
                            <div class="card" style="width: 100%; padding: 10px;">
                                <div class="row no-gutters">
                                    <div class="col-md-4">
                                        <img class="card-img-left"
                                            src="<?php echo BASE_URL . 'uploads/' . $item['docimage']; ?>" alt="Doctor Image"
                                            style="width: 100%; height: auto; border-radius: 10px;">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <div class="doctor-details">
                                                <label class="detail-title">Doctor Name:</label>
                                                <span class="detail-value"><?php echo $item['docname']; ?></span> <br>

                                                <label class="detail-title">Department:</label>
                                                <span class="detail-value"><?php echo $item['dname']; ?></span> <br>

                                                <label class="detail-title">Price:</label>
                                                <span class="detail-value"><?php echo $item['fees']; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Custom CSS -->
                            <style>
                                .doctor-details {
                                    font-size: 18px;
                                    line-height: 1.6;
                                }

                                .detail-title {
                                    font-weight: bold;
                                    color: #007bff;
                                    margin-right: 10px;
                                    font-size: 22px;
                                    /* Increased font size */
                                }

                                .detail-value {
                                    font-weight: normal;
                                    color: #333;
                                    font-size: 20px;
                                    /* Slightly larger font for the value */
                                }

                                .card-body {
                                    padding: 20px;
                                }
                            </style>

                            <!-- Doctor Details Displaying card ending-->
                            

                    <h3>Fill the necessary details</h3>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="slotid">Select your slot:</label>
                            <?php
                            $options = $dao->createOptions('slotname', 'slotid', "slot_table");
                            echo $form->dropDownList('slotid', array('class' => 'form-control'), $options);
                            ?>
                            <?= $validator->error('slotid'); ?>
                        </div>

                        <div class="form-group">
                            <label for="adate">Appointment Date:</label>
                            <?= $form->inputBox('adate', array('class' => 'form-control'), "date") ?>
                            <span style="color:red;"><?= $validator->error('adate'); ?></span>
                        </div>

                        <div class="card-action text-center">
                            <button type="submit" name="btn_booking" class="btn btn-success">Submit</button>
                            <button type="reset" class="btn btn-danger">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<?php include("footer.php"); ?>