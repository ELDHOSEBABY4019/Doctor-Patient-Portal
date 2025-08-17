<?php	
require('../config/autoload.php');
include("dbcon.php");
$bid = $_SESSION['bidstatus'];
$sql = "update booking_table set status=3 where  bid=".$bid;

$conn->query($sql);
echo "<script> alert('Appointment Cancelled successfully');</script> ";
header('location:viewtodayappointment.php');



?>