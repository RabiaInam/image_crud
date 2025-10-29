<?php
$host = "localhost";
$user = "root";   // username change karen apna rakhen
$pass = "";       // pasword bhi rakehn
$db   = "aptech-db"; // databse k name jo rkhna chaehen match karen

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>


<!-- Query of the mysql  -->
<!-- CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  photo VARCHAR(255)
); -->
