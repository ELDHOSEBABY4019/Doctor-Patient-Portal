<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header.php'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>All Cancelled Appointments</h1>
                <table border="1" class="table" style="margin-top:100px;">
                    <tr>
                        <th>Patient First Name</th>
                        <th>Patient Last Name</th>
                        <th>Doctor Name</th>
                        <th>Department</th>
                        <th>Booking Date</th>
                        <th>Time</th>
                        <th>Appointment Date</th>

                    </tr>
                    <?php

                    $config = array(
                        'bid' => true,
                        'hiddenfields' => array('bid'),
                        'actions_td' => false,
                    );


                    $join = array(
                        'doc_table as dt' => array('dt.docid=s.docid', 'join'),
                        'slot_table as sl' => array('sl.slotid=s.slotid', 'join'),
                        'dept as dep' => array('dep.did=s.did', 'join'),
                        'patient_table as pt'=> array('pt.pid=s.pid', 'join'),
                    );

                    $actions = null;

                    //$fields=array('e_id','e_name','e_age','e_image');
/*$fields=array('s_id','s_name','s_age','s_sex','d_no','s_dob','s_image');//field name*/
                    $fields = array('bid','pt.fname','pt.lname','dt.docname', 'dep.dname', 'cdate', 'sl.slotname', 'adate', );
                    $users = $dao->selectAsTable($fields, 'booking_table as s', 's.status=2', $join, $actions, $config);//table name    
                    echo $users;


                    ?>
                </table>
            </div>





        </div><!-- End row -->
    </div><!-- End container -->
</div><!-- End container_gray_bg -->