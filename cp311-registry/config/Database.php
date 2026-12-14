<?php 

class Database {

public function  connect() { 

$host = "localhost";
$dbname = "cp311_registry";
$username = "root";
$password = "Jay9Nine!";

try {
    $conn =  new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4" , $username, $password); 

    return $conn;


} catch (PDOException $e) {
    die("Database connection Failed: " . $e->getMessage());
}

}
}