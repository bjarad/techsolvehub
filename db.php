<?php
$host = "localhost";  
$user = "root";       
$password = "";       
$database = "techsolvehub_DB";  

$conn = new mysqli($host, $user, $password, $database);
/*
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
else{
    echo" succsefully connected";
}
?>
*/