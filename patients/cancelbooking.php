<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header1.php'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>Cancel Appointment</h1>
                <div class="container_gray_bg" id="home_feat_1">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-11" style="width: 100.666667%">
                                <table border="1" class="table" style="margin-top:100px; ">
                                    <tr>
                                        <th>Doctor Name</th>
                                        <th>Department</th>
                                        <th>Booking Date</th>
                                        <th>Time</th>
                                        <th>Appointment Date</th>
                                        <th>Action</th>
                                    </tr>
                                    <?php

                                    $actions = array(
                                        'delete' => array('label' => 'Cancel Booking', 'link' => 'cancelbookingsubpart.php', 'params' => array('id' => 'bid'), 'attributes' => array('class' => 'btn btn-danger'))
                                    );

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
                                    );

                                    $cdate = date("Y-m-d");

                                    // $join=array(
//     'dept as dt'=>array('dt.dno=s.dno','join'),
                                    
                                    // 'batch as bt'=>array('bt.batchid=s.batchid','join')
                                    
                                    // );  
// $fields=array('sid','sname','sage','ssex','dt.dname','sdob','simage','bt.batchname');
                                    
                                    // $users=$dao->selectAsTable($fields,'student as s',1,$join,$actions,$config);
                                    
                                    // echo $users;
                                    


                                    // $fields=array('pid','fname','lname','dob','gender','email','phno');
                                    $fields = array('bid', 'dt.docname', 'dep.dname', 'cdate', 'sl.slotname', 'adate', );
                                    $users = $dao->selectAsTable(
                                        $fields,
                                        'booking_table as s',
                                        's.status = 1 and s.pid=' . $_SESSION['pid'] . ' AND s.adate >= "' . $cdate . '"',
 
                                        $join,
                                        $actions,
                                        $config
                                    );

                                    echo $users;


                                    ?>
                                </table>
                            </div>





                        </div><!-- End row -->
                    </div><!-- End container -->
                </div><!-- End container_gray_bg -->