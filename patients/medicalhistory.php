<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header1.php'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>All Appointment</h1>
                <table border="1" class="table" style="margin-top:100px; ">
                    <tr>
                        <th>Disease Reason</th>
                        <th>Prescription</th>
                        <th>Doctor Name</th>
                        <th>Department</th>
                        <th>Time Slot</th>
                        <th>Appointment Date</th>
                        <th>Next Appointment</th>

                    </tr>
                    <?php

                    $actions = null;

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
                        'dept as dep' => array('dep.did=s.did', 'join')
                    );
                                     




                    // $fields=array('pid','fname','lname','dob','gender','email','phno');
                    $fields = array('disease', 'prescription', 'dt.docname', 'dep.dname', 'sl.slotname', 'adate', 'nextap');
                    $users = $dao->selectAsTable($fields, 'medical_table as s', 's.pid=' . $_SESSION['pid'], $join, $actions, $config);//table name    
                    echo $users;


                    ?>
                </table>
            </div>





        </div><!-- End row -->
    </div><!-- End container -->
</div><!-- End container_gray_bg -->