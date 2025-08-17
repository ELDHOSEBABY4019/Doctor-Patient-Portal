<?php
require('../config/autoload.php');
include("header.php");
include 'dbcon.php';
$dao = new DataAccess();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $disease = $_POST['disease'];
    $prescription = $_POST['prescription'];
    $nextap = $_POST['nextap'];

    if (strtotime($nextap) <= strtotime(date('Y-m-d'))) {
        echo "<script>alert('Next appointment date must be in the future.');
        window.history.back();
        </script>";
        exit();
    }
    // Sanitize the input
    $_SESSION['bidstatus'] = (int) $_GET['id'];
    $bid = $_SESSION['bidstatus'];
    // Fetch booking details based on docid
    $info2 = $dao->getData('*', 'booking_table', 'bid=' . $bid);

    if (count($info2) > 0) {
        $item = $info2[0];
        $pid = $item["pid"];
        $docid = $item["docid"];
        $did = $item["did"];
        $slotid = $item["slotid"];
        $adate = $item["adate"];

        // Insert data into the 'book' table
        $data = array(
            'pid' => $pid,
            'disease' => $disease,
            'prescription' => $prescription,
            'docid' => $docid,
            'did' => $did,
            'slotid' => $slotid,
            'adate' => $adate,
            'nextap' => $nextap,
        );

        if ($dao->insert($data, 'medical_table')) {
            echo "<script>alert('Consultation Successful');            
            window.location.href = 'updatestatus3.php';
            </script>";
            

            exit();
        } else {
            echo "Error: Failed to insert consultation details.";
        }
    } else {
        echo "No booking found for the given ID.";
    }
}
?>
<html>

<head>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h2>Doctor Prescription</h2>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                Disease Cause: <br>
                                <textarea type="text" name="disease" class="form-control" required></textarea><br>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                Prescription: <br>
                                <textarea type="text" name="prescription" class="form-control" required></textarea><br>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                Next Appointment: <br>
                                <input type="date" name="nextap" class="form-control" required>
                            </div>
                        </div>

                        <div class="card-action">
                            <button type="submit" name="btn_insert" class="btn btn-success">Submit</button>
                            <button type="reset" class="btn btn-danger">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>