<?php

require('../config/autoload.php');
include("header.php");
$dao = new DataAccess();
//$a = $_SESSION['docid'];
//$info = $a;
$info = $dao->getData('*', 'doc_table', 'docid=' . $_SESSION['docid']);
$file = new FileUpload();

$elements = array("docname" => $info[0]['docname'], "rid" => $info[0]['rid'], "pass" => $info[0]['pass'], "did" => $info[0]['did'], "quali" => $info[0]['quali'], "email" => $info[0]['email'], "dob" => $info[0]['dob'], "phone" => $info[0]['phone'], "joindate" => $info[0]['joindate'], "docimage" => $info[0]['docimage'], "fees" => $info[0]['fees']);

$form = new FormAssist($elements, $_POST);

$labels = array(
    'docname' => "Doctor Name",
    "rid" => "Registration ID",
    "pass" => "Password",
    "did" => "Dept name",
    "quali" => "Qualification",
    "email" => "Email ID",
    "dob" => "Date of Birth",
    "phone" => "Phone Number",
    "joindate" => "Join Date",
    "docimage" => "Doctor Image",
    "fees" => "Fees",

);

$rules = array(

    "docname" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "rid" => array("required" => true, "minlength" => 1, "maxlength" => 5, "integeronly" => true),
    "pass" => array("required" => true, "minlength" => 0, "maxlength" => 100, "alphaonly" => true),
    "did" => array("required" => true),
    "quali" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "email" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "dob" => array("required" => true),
    "phone" => array("required" => true, "minlength" => 0, "maxlength" => 10, "integeronly" => true),
    "joindate" => array("required" => true),
    //"docimage"=> array('filerequired'=>true),
    "fees" => array("required" => true, "minlength" => 1, "maxlength" => 5, "integeronly" => true)
);


$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_update"])) {

    if ($validator->validate($_POST)) {
        if (isset($_FILES['docimage']['name'])) {
            if ($fileName = $file->doUploadRandom($_FILES['docimage'], array('.jpg', '.png', '.jpeg'), 100000, 5, '../uploads')) {
                $flag = true;
            }
        }
        $data = array(

            'docname' => $_POST['docname'],
            'rid' => $_POST['rid'],
            'pass' => $_POST['pass'],
            'did' => $_POST['did'],
            'quali' => $_POST['quali'],
            'email' => $_POST['email'],
            'dob' => $_POST['dob'],
            'phone' => $_POST['phone'],
            'joindate' => $_POST['joindate'],
            //'docimage'=>$fileName,
            'fees' => $_POST['fees'],
        );
        $condition = 'docid=' . $_GET['id'];
        if (isset($flag)) {
            $data['docimage'] = $fileName;

        }

        if ($dao->update($data, 'doc_table', $condition)) {
            $msg = "Successfully Updated";


        } else {
            $msg = "Updation Failed";
        }


        ?>

        <span style="color:red;"><?php echo $msg; ?></span>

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
                    <h2>Doctor Profile</h2>
                    <form action="" method="POST" enctype="multipart/form-data">

                        <div class="row">
                            <div class="col-md-6">
                                Doctor Name:
                                <?=// $form->textBox('docname',array('class'=>'form-control')); 
                                    $form->textBox('docname', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                <?= $validator->error('docname'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Registration ID:
                                <?= //$form->textBox('rid',array('class'=>'form-control')); 
                                    $form->textBox('rid', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                <?= $validator->error('rid'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Password:
                                <?= //$form->textBox('pass',array('class'=>'form-control')); 
                                    $form->textBox('pass', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                <?= $validator->error('pass'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <!-- <div class="row">
                                    <div class="col-md-6">
                                        Dept name:
                                        <?php
                                        // $options = $dao->createOptions('dname', 'did', "dept");
                                        // echo $form->dropDownList('did', array('class' => 'form-control'), $options); ?>
                                        <?php //$validator->error('did'); ?>
                                    </div>
                                </div> -->

                                <div class="row">
                                    <div class="col-md-6">
                                        Qualification:
                                        <?= //$form->textBox('quali',array('class'=>'form-control')); 
                                            $form->textBox('quali', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                        <?= $validator->error('quali'); ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        E-mail:
                                        <?= //$form->textBox('email',array('class'=>'form-control')); 
                                            $form->textBox('email', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                        <?= $validator->error('email'); ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        Date Of Birth:
                                        <?= $form->inputBox('dob', array('class' => 'form-control', 'readonly' => 'readonly'), "date") ?>
                                        <span style="color:red;"><?= $validator->error('dob'); ?></span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        Phone Number:
                                        <?= //$form->textBox('phone',array('class'=>'form-control')); 
                                            $form->textBox('phone', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                        <?= $validator->error('phone'); ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        Date Of Join:
                                        <?= $form->inputBox('joindate', array('class' => 'form-control', 'readonly' => 'readonly'), "date") ?>
                                        <span style="color:red;"><?= $validator->error('joindate'); ?></span>
                                    </div>
                                </div>

                                <!-- <div class="row">
                                    <div class="col-md-6">
                                        Doctor Image:
                                        <?php //$form->fileField('docimage', array('class' => 'form-control')); ?>
                                        <span style="color:red;"><?php //$validator->error('docimage'); ?></span>
                                    </div>
                                </div> -->

                                <div class="row">
                                    <div class="col-md-6">
                                        Fees:
                                        <?= //$form->textBox('fees',array('class'=>'form-control')); 
                                            $form->textBox('fees', array('class' => 'form-control', 'readonly' => 'readonly')); ?>
                                        <?= $validator->error('fees'); ?>
                                    </div>
                                </div>




                                <!-- <button type="submit" name="btn_update">Submit</button> -->
                    </form>


</body>

</html>