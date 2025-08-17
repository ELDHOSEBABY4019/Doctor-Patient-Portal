<?php require('../config/autoload.php'); ?>

<?php
$dao=new DataAccess();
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
                    'delete'=>array('label'=>'Delete','link'=>'deletedoctor.php','params'=>array('id'=>'docid'),'attributes'=>array('class'=>'btn btn-danger'))    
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
$users=$dao->selectAsTable($fields,'doc_table as s','status=1',$join,$actions,$config);//table name    
echo $users;       
                   
    
?>             
                </table>
            </div>    

            
            
            
            
        </div><!-- End row -->
    </div><!-- End container -->
    </div><!-- End container_gray_bg -->



















































    <?php 

 require('../config/autoload.php'); 
 include("header1.php");

 $dao = new DataAccess();
 $file = new FileUpload();

 $elements = array("slotid" => "", "adate" => "");

 $form = new FormAssist($elements, $_POST);

 $labels = array(
     'slotid' => "Select your slot",
     'adate' => "Select your appointment date",
 );  

 $docid = $_GET['id']; 
 $pid = $_SESSION['pid'];
 $did = $_SESSION['did'];
 $cdate = date("Y-m-d");  // Corrected line

 $rules = array(
     "pid" => $pid,
     "docid" => $docid,
     "slotid" => array("required" => true),  
     "did" => $did,  // Corrected line
     "cdate" => $cdate,  // Corrected line
     "adate" => array("required" => true),
 );

 $validator = new FormValidator($rules, $labels);

 if (isset($_POST["btn_booking"]))  // Changed to btn_booking
 {
     if ($validator->validate($_POST))
     {
         if ($fileName = $file->doUploadRandom($_FILES['docimage'], array('.jpg','.png','.jpeg'), 100000, 5, '../uploads'))
         {
             $data = array(
                 'slotid' => $_POST['slotid'],
                 'adate' => $_POST['adate'],
             );

             if ($dao->insert($data, "booking_table"))
             {
                 echo "<script> alert('Appointment Booked successfully');</script> ";
             }
             else
             {
                 $msg = "Registration failed";
             } 
         ?>
         <span style="color:red;"><?php echo $msg; ?></span>
         <?php
         }
         else
         {
             echo $file->errors();
         }
     }
 }
?>

<html>
<head>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .centered-form {
            min-height: 100vh; /* Ensures the form takes up full screen height */
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="row">
        <div class="col-md-12">
            <div class="card">                  
                <div class="card-body">
                    <h2>Appointment Booking</h2>

                    <form action="" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="slotid">Select your slot:</label>
                                <?php
                                    $options = $dao->createOptions('slotname', 'slotid', "slot_table");
                                    echo $form->dropDownList('slotid', array('class' => 'form-control'), $options); 
                                ?>
                                <?= $validator->error('slotid'); ?>
                            </div>

                            <div class="form-group">
                                <label for="adate">Appointment Date:</label>
                                <?= $form->inputBox('adate', array('class' => 'form-control'), "date") ?>
                                <span style="color:red;"><?= $validator->error('adate'); ?></span>
                            </div>

                            <div class="card-action text-center">
                                <button type="submit" name="btn_booking" class="btn btn-success">Submit</button>
                                <button type="reset" class="btn btn-danger">Cancel</button>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php include("footer.php"); ?>

    
    
