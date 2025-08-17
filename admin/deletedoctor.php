<?php	
include("dbcon.php");
$bid = $_GET['id'];
$sql = "update doc_table set status=2 where  docid=".$bid;

$conn->query($sql);

 header('location:viewdoctors.php');



?>