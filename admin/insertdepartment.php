<?php 

 require('../config/autoload.php'); 
include("header.php");
$dao=new DataAccess();
$file=new FileUpload();
/*$elements=array(
        "sname"=>"","sage"=>"","ssex"=>"","deptno"=>"","sdob"=>"","simage"=>"");*/
$elements=array(
        "dname"=>"","dimage"=>"");


$form=new FormAssist($elements,$_POST);





/*$labels=array('sname'=>"Student Name","sage"=>"Student Age","ssex"=>"Student Gender","deptno"=>"Dept name","sdob"=>"Student Date Of Birth","simage"=>"Student Image" );
*/
$labels=array('dname'=>"Department Name","dimage"=>"Department Image" );




$rules=array(
    "dname"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaonly"=>true),    
    "dimage"=> array('filerequired'=>true)
     
);
    
    
$validator = new FormValidator($rules,$labels);

if(isset($_POST["btn_insert"]))
{

if($validator->validate($_POST))
{
	
if($fileName=$file->doUploadRandom($_FILES['dimage'],array('.jpg','.png','.jpeg'),100000,5,'../uploads'))
		{
echo"haiclear";
$data=array(

        'dname'=>$_POST['dname'],        
        'dimage'=>$fileName,
    );
  
    if($dao->insert($data,"dept"))
    {
        echo "<script> alert('New record created successfully');</script> ";
        //header('location:viewstudentsbatchimage.php');
    }
    else
        {$msg="Registration failed";} ?>

<span style="color:red;">
    <?//php echo $msg; ?></span>

<?php
    
}
else
echo $file->errors();
}

}


?>
<html>
<head>
</head>
<body>
<div class="row">
              <div class="col-md-12">
                <div class="card">                  
                  <div class="card-body">
    
    <h2>Add Department</h2>
 <form action="" method="POST" enctype="multipart/form-data">
 
<div class="row">
<div class="col-md-6">
Name:

<?= $form->textBox('dname',array('class'=>'form-control')); ?>
<?= $validator->error('dname'); ?>

</div>
</div>

<div class="row">
<div class="col-md-6">
IMAGE:

<?= $form->fileField('dimage',array('class'=>'form-control')); ?>
<span style="color:red;"><?= $validator->error('dimage'); ?></span>

</div>
</div>

<div class="card-action">
	<button type="submit" name="btn_insert" class="btn btn-success" >Submit</button>
	                    
        <button type="reset" class="btn btn-danger">Cancel</button>
                  </div>

</form>

<div class="row">
              <div class="col-md-12">
                <div class="card">                  
                  <div class="card-body">
<h1>All Departments</h1>   
                <table  border="1" class="table table-hover" style="margin-top:100px;">
                    <tr>                        
                                   
                        <th scope="col">Department Name</th>
                        <th scope="col">Image</th>
                       
                    </tr>
<?php
    
    $actions="";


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
//$fields=array('docid','docname','rid','did','email','phone','docimage');//field name
$fields=array('did','dname','dimage');
$users=$dao->selectAsTable($fields,'dept as s','status=1',$join,$actions,$config);//table name    
echo $users;       
                   
    
?>             
                </table>
            </div>    

            
            
            
            
        </div><!-- End row -->
    </div><!-- End container -->
    </div><!-- End container_gray_bg -->

</body>

</html>


