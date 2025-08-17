<?php require('../config/autoload.php'); ?>

<?php
$dao=new DataAccess();

$info=$dao->getData('*','doc_table','did='.$_GET['id']);
?>
<?php include('header.php'); ?>
<div class="row">
              <div class="col-md-12">
                <div class="card">                  
                  <div class="card-body">
                <h1>All Doctors</h1>   
                <table  border="1" class="table table-hover" style="margin-top:100px;">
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
    
    $actions=array(
                    'edit'=>array('label'=>'Edit','link'=>'editdoctordetails.php','params'=>array('id'=>'docid'),'attributes'=>array('class'=>'btn btn-primary')),    
                    //'delete'=>array('label'=>'Delete','link'=>'deletedoctor.php','params'=>array('id'=>'docid'),'attributes'=>array('class'=>'btn btn-danger'))    
                  );


    $config=array(
                    'docid'=>true,
                    'hiddenfields'=>array('docid'),
                    'actions_td'=>false,
                    'images'=>array(
                                    'field'=>'docimage',//field name
                                    'path'=>'../uploads/',
                                    'attributes'=>array('style'=>'width:100px;'))        
                );

   
   $join=array(   );  



//$fields=array('e_id','e_name','e_age','e_image');
/*$fields=array('s_id','s_name','s_age','s_sex','d_no','s_dob','s_image');//field name*/
$fields=array('docid','docname','rid','did','email','phone','docimage');//field name
//$users=$dao->selectAsTable($fields,'doc_table as s','status=1','did='.$info,$join,$actions,$config);//table name 

$users = $dao->selectAsTable(
  'doc_table' , 
  'status = 1 AND did = ' . intval($info),
  $fields,  // Use intval() to ensure it's a number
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
    
    
