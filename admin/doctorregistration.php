<?php

require('../config/autoload.php');
include("header.php");
$dao = new DataAccess();
$file = new FileUpload();
$elements = array(
    "docname" => "",
    "rid" => "",
    "pass" => "",
    "did" => "",
    "quali" => "",
    "email" => "",
    "dob" => "",
    "phone" => "",
    "joindate" => "",
    "docimage" => "",
    "fees" => ""
);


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
    "rid" => array("required" => true, "minlength" => 1, "maxlength" => 5, "integeronly" => true,"unique" => array("field" => "rid", "table" => "doc_table")),
    "pass" => array("required" => true, "minlength" => 0, "maxlength" => 100, "alphaonly" => true),
    "did" => array("required" => true),
    "quali" => array("required" => true, "minlength" => 3, "maxlength" => 30, "alphaonly" => true),
    "email" => array("required" => true, "minlength" => 3, "maxlength" => 30, "email" => true,"unique" => array("field" => "email", "table" => "doc_table")),
    "dob" => array("required" => true),
    "phone" => array("required" => true, "minlength" => 10, "maxlength" => 10, "integeronly" => true,"unique" => array("field" => "phone", "table" => "doc_table")),
    "joindate" => array("required" => true),
    "docimage" => array('filerequired' => true),
    "fees" => array("required" => true, "minlength" => 1, "maxlength" => 5, "integeronly" => true)
);


$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_insert"])) {

    if ($validator->validate($_POST)) {

        if ($fileName = $file->doUploadRandom($_FILES['docimage'], array('.jpg', '.png', '.jpeg'), 100000, 5, '../uploads')) {
            //echo"haiclear";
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
                'docimage' => $fileName,
                'fees' => $_POST['fees'],
            );

            if ($dao->insert($data, "doc_table")) {
                echo "<script> alert('New record created successfully');</script> ";
                echo "New record created successfully..... ";
                header('location:viewdoctors.php');
            } else {
                $msg = "Registration failed";
            }


            ?>

            <span style="color:red;"><?php echo $msg; ?></span>

            <?php

        } else
            echo $file->errors();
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
                    <h2>Doctor Registration</h2>
                    <form action="" method="POST" enctype="multipart/form-data">

                        <div class="row">
                            <div class="col-md-6">
                                Doctor Name:
                                <?= $form->textBox('docname', array('class' => 'form-control')); ?>
                                <?= $validator->error('docname'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Registration ID:
                                <?= $form->textBox('rid', array('class' => 'form-control')); ?>
                                <?= $validator->error('rid'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Password:
                                <?= $form->textBox('pass', array('class' => 'form-control')); ?>
                                <?= $validator->error('pass'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Dept name:
                                <?php
                                $options = $dao->createOptions('dname', 'did', "dept");
                                echo $form->dropDownList('did', array('class' => 'form-control'), $options); ?>
                                <?= $validator->error('did'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Qualification:
                                <?= $form->textBox('quali', array('class' => 'form-control')); ?>
                                <?= $validator->error('quali'); ?>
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
                                Date Of Birth:
                                <?= $form->inputBox('dob', array('class' => 'form-control'), "date") ?>
                                <span style="color:red;"><?= $validator->error('dob'); ?></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Phone Number:
                                <?= $form->textBox('phone', array('class' => 'form-control')); ?>
                                <?= $validator->error('phone'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Date Of Join:
                                <?= $form->inputBox('joindate', array('class' => 'form-control'), "date") ?>
                                <span style="color:red;"><?= $validator->error('joindate'); ?></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Doctor Image:
                                <?= $form->fileField('docimage', array('class' => 'form-control')); ?>
                                <span style="color:red;"><?= $validator->error('docimage'); ?></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                Fees:
                                <?= $form->textBox('fees', array('class' => 'form-control')); ?>
                                <?= $validator->error('fees'); ?>
                            </div>
                        </div>

                        <div class="card-action">
                            <button type="submit" name="btn_insert" class="btn btn-success">Submit</button>

                            <button type="reset" class="btn btn-danger">Cancel</button>
                        </div>



                    </form>


</body>

</html>