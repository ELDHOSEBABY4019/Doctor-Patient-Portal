<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header.php'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>All Patients</h1>
                <div class="container_gray_bg" id="home_feat_1">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-11">
                                <table border="1" class="table table-hover" style="margin-top:100px;">
                                    <tr>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Date of Birth</th>
                                        <th>Gender</th>
                                        <th>E-mail</th>
                                        <th>Ph.No.</th>


                                    </tr>
                                    <?php
                                    $actions = "";
                                    $config = array(
                                        'pid' => true,
                                        'hiddenfields' => array('pid'),
                                        'actions_td' => false,
                                        /*'images'=>array(
                                                        'field'=>'docimage',//field name
                                                        'path'=>'../uploads/',
                                                        'attributes'=>array('style'=>'width:100px;'))   */
                                    );


                                    $join = array();



                                    //$fields=array('e_id','e_name','e_age','e_image');
/*$fields=array('s_id','s_name','s_age','s_sex','d_no','s_dob','s_image');//field name*/
                                    //$fields=array('docid','docname','rid','did','quali','email','phone','docimage');//field name
                                    

                                    $fields = array('pid', 'fname', 'lname', 'dob', 'gender', 'email', 'phno');
                                    $users = $dao->selectAsTable($fields, 'patient_table as s', 1, $join, $actions, $config);//table name    
                                    echo $users;


                                    ?>
                                </table>
                            </div>





                        </div><!-- End row -->
                    </div><!-- End container -->
                </div><!-- End container_gray_bg -->