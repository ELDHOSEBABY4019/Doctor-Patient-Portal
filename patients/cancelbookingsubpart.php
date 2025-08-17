<?php 
require('../config/autoload.php'); 
$dao = new DataAccess();
include("dbcon.php");

// Sanitize input to prevent SQL injection
$bid = intval($_GET['id']); // Ensures $bid is an integer

// Fetch the price of the booking
$q = "SELECT price FROM booking_table WHERE bid = $bid";
$info = $dao->query($q);


$item = $info[0];
$price = $item['price']; // Access the price from the result

// Calculate 10% of the price
$cancel_price = $price * 0.1;

// Update the booking table
$sql = "UPDATE booking_table SET status = 2, price = $cancel_price WHERE bid = $bid";
$conn->query($sql);
//echo "<script> alert('Appointment Cancelled successfully');</script> ";
header('location:cancellationsuccess.php');


?>
