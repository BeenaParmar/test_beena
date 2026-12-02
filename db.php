<?php
$servername = "Localhost";
$username = "root";
$password = "";
$dbname = "resturant_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if(!$conn){
    echo "connection failed";
}
?>
