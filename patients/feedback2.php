<?php
require('../config/autoload.php');
include("header1.php");
include 'dbcon.php';
$dao = new DataAccess();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $feedback = $_POST['feedback'];
    //$prescription = $_POST['prescription'];
    //$nextap =  $_POST['nextap'];
    // Sanitize the input
    $docid = (int) $_GET['id'];

    // Fetch booking details based on docid
    $info2 = $dao->getData('*', 'booking_table', 'bid=' . $docid);
    
    if (count($info2) > 0) {
        $item = $info2[0];
        //$pid = $item["pid"];
        $docid = $item["docid"];
        //$slotid = $item["slotid"];
        //$adate = $item["adate"];

        // Insert data into the 'book' table
        $data = array(
          //  'pid' => $pid,
            'feedback' => $feedback,
          //  'prescription' => $prescription,
            'docid' => $docid,
          //  'slotid' => $slotid,
          //  'adate' => $adate,
          //  'nextap'=> $nextap,
        );

        if ($dao->insert($data, 'feedback')) {
            echo "<script>alert('Thank You for your feedback');            
            window.location.href = 'feedback.php';
            </script>";
            //header('Location: todayappointment.php');
            
            exit();
        } else {
            echo "Error: Failed to insert feedback.";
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
                <h2>Feedback</h2>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mx-auto text-center">
                            <label for="feedback">Write Your Feedback:</label><br>
                            <textarea id="feedback" name="feedback" class="form-control" rows="5" required></textarea><br>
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
<?php include("footer.php"); ?>