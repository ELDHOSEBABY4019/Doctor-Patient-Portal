<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header.php'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>Report 1</h1>
                <div class="container_gray_bg" id="home_feat_1">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-11">
                                <table border="1" class="table table-hover" style="margin-top:100px;">
                                    <tr>

                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Department</th>
                                        
                                        <th>Slot Time</th>
                                        <th>Appointment Date</th>
                                        

                                    </tr>
                                    <?php

                                    $actions = "";

                                    $config = array(
                                        'bid' => true,
                                        'hiddenfields' => array('bid'),
                                        'actions_td' => false,
                                        /*'images'=>array(
                                                        'field'=>'docimage',//field name
                                                        'path'=>'../uploads/',
                                                        'attributes'=>array('style'=>'width:100px;'))   */
                                    );


                                    $join = array(
                                        'doc_table as dt' => array('dt.docid=s.docid', 'join'),
                                        'slot_table as sl' => array('sl.slotid=s.slotid', 'join'),
                                        'dept as dep' => array('dep.did=s.did', 'join'),
                                        'patient_table as pt' => array('pt.pid=s.pid', 'join'),
                                    );
                                    
                                    

                                    $fields = array('bid', 'pt.fname', 'pt.lname', 'dep.dname',  'sl.slotname', 'adate');
                                    $users = $dao->selectAsTable($fields, 'booking_table as s', 's.status=1 and s.docid='.$_SESSION['docid'], $join, $actions, $config);//table name    
                                    echo $users;


                                    ?>
                                </table>
                            </div>





                        </div><!-- End row -->
                    </div><!-- End container -->
                </div><!-- End container_gray_bg -->