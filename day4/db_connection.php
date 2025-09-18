<?php
$host = "localhost";
$user = "root";
$password = "root";
$database = "test-php";

try {
    $conn = new PDO("mysql:host=$host;dbname=$database", $user, $password);
    
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>