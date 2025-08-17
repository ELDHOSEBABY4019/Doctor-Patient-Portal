<?php require('../config/autoload.php'); ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<?php
$dao = new DataAccess();
?>
<?php include('header.php'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h1>Send Mail</h1>
                <table border="1" class="table table-hover" style="margin-top:100px;">
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Reg.ID</th>
                        <th scope="col">Department</th>
                        <!--<th scope="col">Qualification</th>-->
                        <th scope="col">E-mail</th>
                        <th scope="col">Ph.No.</th>
                        <th scope="col">Image</th>
                        <th scope="col">Action</th>

                    </tr>
                    <?php

                    $actions = array(
                        'edit' => array(
                            'label' => '<i class="fas fa-envelope"></i> ',
                            'link' => 'send.php',
                            'params' => array('id' => 'docid'),
                            'attributes' => array('class' => 'btn btn-icon btn-round btn-info')
                        ),
                    );


                    $config = array(
                        'docid' => true,
                        'hiddenfields' => array('docid'),
                        'actions_td' => false,
                        'images' => array(
                            'field' => 'docimage',//field name
                            'path' => '../uploads/',
                            'attributes' => array('style' => 'width:100px;')
                        )
                    );


                    $join = array(
                        'dept as dt' => array('dt.did=s.did', 'join'),
                    );



                    //$fields=array('e_id','e_name','e_age','e_image');
/*$fields=array('s_id','s_name','s_age','s_sex','d_no','s_dob','s_image');//field name*/
                    $fields = array('s.docid', 's.docname', 's.rid', 'dt.dname', 's.email', 's.phone', 's.docimage');//field name
                    $users = $dao->selectAsTable($fields, 'doc_table as s', 's.status=1', $join, $actions, $config);//table name    
                    echo $users;


                    ?>
                </table>
            </div>





        </div><!-- End row -->
    </div><!-- End container -->
</div><!-- End container_gray_bg -->