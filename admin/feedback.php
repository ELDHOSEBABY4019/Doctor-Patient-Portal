<?php require('../config/autoload.php'); ?>

<?php
$dao = new DataAccess();
?>
<?php include('header.php'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>Feedback</h1>
                <table border="1" class="table" style="margin-top:100px;">
                    <tr>
                        <th>Feedback ID</th>
                        <th>Doctor Name</th>
                        <th>Feedback</th>                      

                    </tr>
                    <?php

                    $config = array(
                        'fid' => true,
                        'hiddenfields' => array('bid'),
                        'actions_td' => false,
                    );


                    $join = array(
                        'doc_table as dt' => array('dt.docid=s.docid', 'join'),                        
                    );

                    $actions = null;

                    //$fields=array('e_id','e_name','e_age','e_image');
/*$fields=array('s_id','s_name','s_age','s_sex','d_no','s_dob','s_image');//field name*/
                    $fields = array('fid','dt.docname','s.feedback' );
                    $users = $dao->selectAsTable($fields, 'feedback as s', 's.status=1', $join, $actions, $config);//table name    
                    echo $users;


                    ?>
                </table>
            </div>





        </div><!-- End row -->
    </div><!-- End container -->
</div><!-- End container_gray_bg -->