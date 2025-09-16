<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "sensor_pir";


try {
    $conn = new mysqli($host, $username, $password, $database);
   
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
