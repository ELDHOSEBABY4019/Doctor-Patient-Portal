
<?php   
include("dbcon.php");
$lid = $_GET['id'];
$sql = "update doc_leave_table set status='2' where leaveid=".$lid;

$conn->query($sql);

 header('location:approveleavedoc.php');



?>