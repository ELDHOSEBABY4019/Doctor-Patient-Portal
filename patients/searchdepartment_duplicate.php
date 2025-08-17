<?php require('../config/autoload.php'); ?>

<?php
$dao=new DataAccess();
?>
<?php include('header1.php'); 


?>

<h1>All Doctors</h1>
    <div class="container_gray_bg" id="home_feat_1">
    <div class="container">
    	<div class="row">
            <div class="col-md-11">
                <table  border="1" class="table" style="margin-top:100px;">
                    <tr>                        
                       <!-- <th>Name</th>
                        <th>Reg.ID</th>
                        <th>Department</th>
                        <th>Qualification</th>
                        <th>E-mail</th> 
                        <th>Ph.No.</th> 
                        <th>Image</th>                                              
                        <th>Action</th>-->
                        <th>Department Name</th>
                        <th>Image</th>         
                        <th>Action</th>
                    </tr>
<?php
    
    $actions=array(
                    'edit'=>array('label'=>'Select','link'=>'searchdoctor.php','params'=>array('id'=>'did'),'attributes'=>array('class'=>'btn btn-success')),    
                    //'delete'=>array('label'=>'Delete','link'=>'editdoctordetails.php','params'=>array('id'=>'did'),'attributes'=>array('class'=>'btn btn-success'))    
                  );

    $config=array(
                    'did'=>true,
                    'hiddenfields'=>array('did'),
                    'actions_td'=>false,
                    'images'=>array(
                                    'field'=>'dimage',//field name
                                    'path'=>'../uploads/',
                                    'attributes'=>array('style'=>'width:100px;'))        
                );

   
   $join=array(   );  



//$fields=array('e_id','e_name','e_age','e_image');
/*$fields=array('s_id','s_name','s_age','s_sex','d_no','s_dob','s_image');//field name*/
//$fields=array('docid','docname','rid','did','quali','email','phone','docimage');//field name
$fields=array('did','dname','dimage');
$users=$dao->selectAsTable($fields,'dept as s',1,$join,$actions,$config);//table name    
echo $users;       
                   
    
?>             
                </table>
            </div>    

            
            
            
            
        </div><!-- End row -->
    </div><!-- End container -->
    </div><!-- End container_gray_bg -->
    
    <?php include("footer.php");	?>
