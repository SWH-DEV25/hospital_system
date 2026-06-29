<?php
$host = "localhost";
$user = "root";
$pass = "";
// Yahan humne hospital_db hata kar aap ka mojudah database naam likh diya hai
$dbname = "hospital_db"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>