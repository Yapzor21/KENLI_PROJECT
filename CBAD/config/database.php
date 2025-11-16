<?php

$host = 'localhost';
$dbname = 'medicine_inventory';
$username = 'root';
$password = '';

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    
   
    if ($conn->connect_error) {
        die(json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $conn->connect_error]));
    }
    
   
    $conn->set_charset("utf8");
    
} catch (Exception $e) {
    die(json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]));
}
?>
