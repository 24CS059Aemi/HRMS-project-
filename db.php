<?php
$host = "localhost";
$dbname = "dayflow_db";
$username = "root"; // default XAMPP/WAMP
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}
?>
