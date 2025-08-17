<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header.php'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>Leave History</h1>
                <table border="1" class="table table-hover" style="margin-top:100px;">
                    <tr>
                        <th scope="col">Doctor Name</th>
                        <th scope="col">Department</th>
                        <th scope="col">From Date</th>
                        <th scope="col">To Date</th>
                        <!--<th scope="col">Qualification</th>-->
                        <th scope="col">Reason</th>
                        <!-- <th scope="col">Ph.No.</th>
                        <th scope="col">Image</th>
                        <th scope="col">Action</th> -->

                    </tr>
                    <?php

                    // $actions = array(
                    //     'edit' => array('label' => 'Edit', 'link' => 'editdoctordetails.php', 'params' => array('id' => 'docid'), 'attributes' => array('class' => 'btn btn-primary')),
                    //     'delete' => array('label' => 'Delete', 'link' => 'deletedoctor.php', 'params' => array('id' => 'docid'), 'attributes' => array('class' => 'btn btn-danger'))
                    // );
                    $actions= "";

                    $config = array(
                        'leaveid' => true,
                        'hiddenfields' => array('leaveid'),
                        'actions_td' => false,
                        // 'images' => array(
                        //     'field' => 'docimage',//field name
                        //     'path' => '../uploads/',
                        //     'attributes' => array('style' => 'width:100px;')
                        // )
                    );


                    $join = array(
                        'dept as dt' => array('dt.did=s.did', 'join'),
                        'doc_table as doc' => array('doc.docid=s.docid', 'join'),
                    );



                    //$fields=array('e_id','e_name','e_age','e_image');
/*$fields=array('s_id','s_name','s_age','s_sex','d_no','s_dob','s_image');//field name*/
                    $fields = array('s.leaveid', 'doc.docname','dt.dname','s.fdate', 's.tdate','s.reason');//field name
                    $users = $dao->selectAsTable($fields, 'doc_leave_table as s', 's.status=2', $join, $actions, $config);//table name    
                    echo $users;


                    ?>
                </table>
            </div>





        </div><!-- End row -->
    </div><!-- End container -->
</div><!-- End container_gray_bg -->