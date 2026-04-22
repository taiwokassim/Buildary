<?php
$db_host = "sql304.infinityfree.com";
$db_user = "if0_41063047";
$db_password = "8HrvoTCyU6m6PCW";
$db_name = "if0_41063047_buildarycourses";

// Create Connection
$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

// Check Connection
if($conn->connect_error) {
 die("connection failed");
} 
// else {
//  echo"connected";
// }
?>