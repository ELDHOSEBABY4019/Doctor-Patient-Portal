<?php

require('../config/autoload.php');
$dao = new DataAccess();
$file = new FileUpload();
/*$elements=array("docname"=>"","rid"=>"","pass"=>"","did"=>"","quali"=>"","email"=>"","dob"=>"","phone"=>"",
                "joindate"=>"",
                "docimage"=>"",
                "fees"=>"");*/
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
    'dob' => "Date Of Birth",
    'gender' => "Sex",
    'email' => "E-mail",
    'phno' => "Phone Number",
    'addr' => "Address",
    'pwrd' => "Password"
);




$rules = array(
    "fname" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "lname" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "dob" => array("required" => true),
    "gender" => array("required" => true, "exist" => array("m", "f", "o")),
    "email" => array("required" => true, "minlength" => 3, "email" => true, "unique" => array("field" => "email", "table" => "patient_table")),
    "phno" => array("required" => true, "minlength" => 0, "maxlength" => 10, "integeronly" => true, "unique" => array("field" => "phno", "table" => "patient_table")),
    "addr" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaspaceonly" => true),
    "pwrd" => array("required" => true, "minlength" => 4, "maxlength" => 50),
    "cpwrd" => array("required" => true, "compare" => array("comparewith" => "pwrd", "operator" => "=")),
);


$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_insert"])) {

    if ($validator->validate($_POST)) {

        $data = array(
            'fname' => $_POST['fname'],
            'lname' => $_POST['lname'],
            'dob' => $_POST['dob'],
            'gender' => $_POST['gender'],
            'email' => $_POST['email'],
            'phno' => $_POST['phno'],
            'addr' => $_POST['addr'],
            'pwrd' => $_POST['pwrd']
        );


        if ($dao->insert($data, "patient_table")) {
            echo "<script> alert('New record created successfully');</script> ";
            //echo "New record created successfully..... ";
            //header('location:patientregistration.php');
        } else {
            $msg = "Registration failed";
        }
    }
}
?>




<html>

<head>
</head>

<body>
    <h2>Patient Registration</h2>
    <form action="" method="POST" enctype="multipart/form-data">

        <div class="row">
            <div class="col-md-6">
                First Name:
                <?= $form->textBox('fname', array('class' => 'form-control')); ?>
                <?= $validator->error('fname'); ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                Last Name:
                <?= $form->textBox('lname', array('class' => 'form-control')); ?>
                <?= $validator->error('lname'); ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                Date Of Birth:
                <?= $form->inputBox('dob', array('class' => 'form-control'), "date") ?>
                <span style="color:red;"><?= $validator->error('dob'); ?></span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                Sex:
                <?php
                $options = array('Male' => "m", "Female" => "f");
                echo $form->radioGroup('gender', array(), $options); ?>
                <?= $validator->error('gender'); ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                E-mail:
                <?= $form->textBox('email', array('class' => 'form-control')); ?>
                <?= $validator->error('email'); ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                Phone Number:
                <?= $form->textBox('phno', array('class' => 'form-control')); ?>
                <?= $validator->error('phno'); ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                Address:
                <?= $form->textArea('addr', array('class' => 'form-control')); ?>
                <?= $validator->error('addr'); ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                Password:
                <?= $form->textBox('pwrd', array('class' => 'form-control')); ?>
                <?= $validator->error('pwrd'); ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                Confirm Password:
                <?= $form->textBox('cpwrd', array('class' => 'form-control')); ?>
                <?= $validator->error('cpwrd'); ?>
            </div>
        </div>






        <button type="submit" name="btn_insert">Submit</button>
    </form>


</body>

</html>