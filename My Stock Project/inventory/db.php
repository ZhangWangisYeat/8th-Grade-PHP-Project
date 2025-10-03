<?php 
 $db = "localhost";
 $dbUsername = "root";
 $dbPassword = "";
 $dbName = "loginsystem";

 // To create the connection to the server
 $conn = mysqli_connect("loca, $dbUsername, $dbPassword, $dbName");

 // To check to see if the connection is actually connected

 if(!$conn) {
 	die("Connection Failed: " . mysqli_connect_error());
 }

 ?>