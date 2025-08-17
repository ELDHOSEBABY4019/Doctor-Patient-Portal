<?php

require('../config/autoload.php');
include("header.php");
$docid = $_SESSION['docid'];
//echo $did;

$file = new FileUpload();
$elements = array(
    "fdate" => "",
    "tdate" => "",
    "reason" => "",//"dr_id"=>""
);

$form = new FormAssist($elements, $_POST);



$dao = new DataAccess();

$labels = array(
    "fdate" => "From Date",
    "tdate" => "To date",
    "reason" => "Leave Reason"
);

$rules = array(
    "fdate" => array("required" => true),
    "tdate" => array("required" => true, 'datecompare' => array('comparewith' => 'fdate', 'operator' => '>')),
    "reason" => array("required" => true, "maxlength" => 30, "alphaspaceonly" => true),
    //"dr_id"=>array("required"=>true)
);

$validator = new FormValidator($rules, $labels);

//$drid= $_SESSION['dr_id'];

if (isset($_POST["btn_insert"])) {
    //echo "read";
    $q = "select * from doc_table where docid=" . $docid;
    $info1 = $dao->query($q);
    $doj = $info1[0]["joindate"];
    $did = $info1[0]["did"];
    //echo $doj;
    if ($_POST['fdate'] < $doj) {
        echo "From date should be greater than joining date....!";
    } else {
        if ($validator->validate($_POST)) {

            $data = array(
                'docid' => $docid,
                'did' => $did,
                'fdate' => $_POST["fdate"],
                'tdate' => $_POST["tdate"],
                'reason' => $_POST["reason"],
                'status' => 1
                //'drname'=>$_POST['drname']
            );

            //$_SESSION['drid']=$_POST['drid'];
            if ($dao->insert($data, "doc_leave_table")) {
                echo "<script>alert('Request for leave has been sented')</script> ";
        
                //header('location:addlave.php');
            } else {
                echo "Failed to apply leave";
                //$msg="Insertion failed";
            }
            ?>

            <!-- <span style="color:red;"><?php echo $msg; ?></span> -->

            <?php

        }

    }
}


?>
<br>
<r><br>
    <html>

    <head>
    </head>

    <body>
        <div style="margin-left:50px">
            <form action="" method="POST" enctype="multipart/form-data">
                <H1><U>DOCTOR LEAVE DETAILS </U></H1>
                <div class="row">
                    <div class="col-md-6">

                        From Date:

                        <?= $form->inputBox('fdate', array('class' => 'form-control'), "date") ?>
                        <?= $validator->error('fdate'); ?>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        To Date:

                        <?= $form->inputBox('tdate', array('class' => 'form-control'), "date") ?>
                        <?= $validator->error('tdate'); ?>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">

                        Reason for Leave:

                        <?= $form->inputBox('reason', array('class' => 'form-control')) ?>
                        <span style="color:red;"><?= $validator->error('reason'); ?></span>

                    </div>
                </div>





                <button type="submit" name="btn_insert">Submit</button>
            </form>


    </body>

    </html>



    <!-- addlave.php
Displaying addlave.php. -->