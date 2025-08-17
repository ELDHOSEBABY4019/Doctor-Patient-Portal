<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header1.php'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>Feedback</h1>
                <table border="1" class="table" style="margin-top:100px;">
                    <tr>
                        
                        <th>Doctor Name</th>
                        <th>Appointment Date</th>
                        <th>Time</th>
                        <th>Action</th>

                    </tr>
                    <?php
                    $actions = array(
                        'edit' => array('label' => 'Feedback', 'link' => 'feedback2.php', 'params' => array('id' => 'bid'), 'attributes' => array('class' => 'btn btn-primary')),
                        
                    );
                    $config = array(
                        'bid' => true,
                        'hiddenfields' => array('bid'),
                        'actions_td' => false,
                    );
                    
                    //$cdate = date("Y-m-d");

                    //$id = $_SESSION['docid'];

                    $join = array(
                        'doc_table as dt' => array('dt.docid=s.docid', 'join'),
                        'slot_table as sl' => array('sl.slotid=s.slotid', 'join'),
                        'dept as dep' => array('dep.did=s.did', 'join'),
                        'patient_table as pt' => array('pt.pid=s.pid', 'join'),
                    );

                    

                    //$fields=array('e_id','e_name','e_age','e_image');
/*$fields=array('s_id','s_name','s_age','s_sex','d_no','s_dob','s_image');//field name*/
                    $fields = array('bid', 'dt.docname', 's.adate', 'sl.slotname');
                    //$users = $dao->selectAsTable($fields, 'booking_table as s', 's.status=1 and s.docid=' . $id .'and s.adate='.$cdate, $join, $actions, $config);//table name    
                    $users = $dao->selectAsTable(
                        $fields,
                        'booking_table as s',
                        's.status=1 ',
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
<?php include("footer.php"); ?>