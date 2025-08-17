<?php require('../config/autoload.php'); ?>
<?php
$dao=new DataAccess();
?>
<?php include('header.php'); ?>
    <div class="container_gray_bg" id="home_feat_1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
            <h1>Approve/Reject Doctor Leave</h1>
                <table  border="1" class="table" style="margin-top:100px;">
                    <tr>
                        
                        <th>lid</th>
                        <th>doctor name</th>
                        <th>from date</th>
                        <th>to date</th>
                         <th>reason</th>
                        <th>APPROVE/REJECT</th>                      
                    </tr>
<?php
    
    $actions=array(
    'Approve'=>array('label'=>'Approve','link'=>'leave_approve.php','params'=>array('id'=>'leaveid'),'attributes'=>array('class'=>'btn btn-success')),
    
    'Reject'=>array('label'=>'Reject','link'=>'leave_reject.php','params'=>array('id'=>'leaveid'),'attributes'=>array('class'=>'btn btn-success'))
    
    );

    $config=array(
        'srno'=>true,
        'hiddenfields'=>array('leaveid'),
        // 'actions_td'=>false,
         /*'images'=>array(
                       'field'=>'d_img',
                        'path'=>'../uploads/',
                       'attributes'=>array(',style'=>'width:100px;'))*/
     );
        
        //$condition="status=1";

   
   $join=array('doc_table as d'=>array('d.docid=l.docid','join') );  

    $fields=array('l.leaveid','d.docname','l.fdate','l.tdate','l.reason');

    $users=$dao->selectAsTable($fields,'doc_leave_table as l','l.status=1',$join,$actions,$config);
    
    echo $users;
                    
                    
                   
    
?>
             
                </table>
            </div>    

            
            
            
            
        </div><!-- End row -->
    </div><!-- End container -->
    </div><!-- End container_gray_bg -->
    
    

    
    
