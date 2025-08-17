<?php

require('../config/autoload.php');
include("header1.php");
$dao = new DataAccess();

$info = $dao->getData('*', 'patient_table', 'pid=' . $_SESSION['pid']);

$file = new FileUpload();

//$elements = array("docname" => $info[0]['docname'], "rid" => $info[0]['rid'], "pass" => $info[0]['pass'], "did" => $info[0]['did'], "quali" => $info[0]['quali'], "email" => $info[0]['email'], "dob" => $info[0]['dob'], "phone" => $info[0]['phone'], "joindate" => $info[0]['joindate'], "docimage" => $info[0]['docimage'], "fees" => $info[0]['fees']);
$elements = array("fname" => $info[0]['fname'], "lname" => $info[0]['lname'], "dob" => $info[0]['dob'], "email" => $info[0]['email'], "phno" => $info[0]['phno'], "addr" => $info[0]['addr'], );
$form = new FormAssist($elements, $_POST);


$labels = array(
    'fname' => "First Name",
    'lname' => "Last Name",
    'dob' => "Date of Birth",
    "email" => "E-mail",
    "phno" => "Phone No.",
    "addr" => "Address",
);


$rules = array(
    "fname" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "lname" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "dob" => array("required" => true),
    "email" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "phno" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "addr" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
);

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_update"])) {

    if ($validator->validate($_POST)) {

        $data = array(

            
            'fname' => $_POST['fname'],
            'lname' => $_POST['lname'],
            'dob' => $_POST['dob'],
            'email' => $_POST['email'],
            'phno' => $_POST['phno'],
            'addr' => $_POST['addr'],

        );
        $condition = 'pid=' . $_SESSION['pid'];
        


        ?>

        <span style="color:red;"><?php //echo $msg; ?></span>

        <?php

    }
}




?>
<html>

<head>
</head>

<body>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h2>View Profile</h2>
                    <form action="" method="POST" enctype="multipart/form-data">

                        <div class="row">
                            <div class="col-md-12">
                                First Name:
                                <?=// $form->textBox('docname',array('class'=>'form-control')); 
                                    $form->textBox('fname', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                <?= $validator->error('fname'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                Last Name:
                                <?=// $form->textBox('docname',array('class'=>'form-control')); 
                                    $form->textBox('lname', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                <?= $validator->error('lname'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                Date Of Birth:
                                <?= $form->inputBox('dob', array('class' => 'form-control', 'readonly' => 'readonly'), "date") ?>
                                <span style="color:red;"><?= $validator->error('dob'); ?></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                E-mail:
                                <?=// $form->textBox('docname',array('class'=>'form-control')); 
                                    $form->textBox('email', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                <?= $validator->error('email'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                Phone No.:
                                <?=// $form->textBox('docname',array('class'=>'form-control')); 
                                    $form->textBox('phno', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                <?= $validator->error('phno'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                Address:
                                <?=// $form->textBox('docname',array('class'=>'form-control')); 
                                    $form->textBox('addr', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                <?= $validator->error('addr'); ?>
                            </div>
                        </div><br>
                        <button type="button" class="btn btn-primary btn-lg" onclick="window.location.href='profileedit.php';">Edit Profile</button>
                    </form>


</body>

</html>