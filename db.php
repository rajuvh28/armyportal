<?php
$conn = new mysqli("localhost","root","","army_db");

if($conn->connect_error){
    die("Database Connection Failed");
}
?>