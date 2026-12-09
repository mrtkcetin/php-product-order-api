<?php
$dbHost     = "localhost";  
$dbUsername = "root";  
$dbPassword = "";  
$dbName     = "database";  
  
$dbc = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);  
  
if ($dbc->connect_error) die("Connection failed: " . $dbc->connect_error);