<?php 

require_once "Database.php";

$dbase=new Database();
$conn = $dbase->connect(); 
echo "Database connected";