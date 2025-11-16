<?php

include '../config/database.php';
include 'auth_check.php';
include 'activity_log.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medicineName = $conn->real_escape_string($_POST["medicineName"]);
    $genericName = $conn->real_escape_string($_POST["genericName"]);
    $category = $conn->real_escape_string($_POST["category"]);
    $quantity = intval($_POST["quantity"]);
    $price = floatval($_POST["price"]);
    $expiryDate = $conn->real_escape_string($_POST["expiryDate"]);
    $description = $conn->real_escape_string($_POST["description"]);
    
    // Validate required fields
    if (empty($medicineName) || empty($genericName) || empty($category) || empty($quantity) || empty($price) || empty($expiryDate)) {
        $_SESSION["error"] = "All required fields must be filled!";
        header("Location: ../create.php");
        exit();
    }
    
    $query = "INSERT INTO medicines (name, generic_name, category, quantity, price, expiry_date, description) 
              VALUES ('$medicineName', '$genericName', '$category', $quantity, $price, '$expiryDate', '$description')";
    
    if ($conn->query($query) === TRUE) {
        $medicine_id = $conn->insert_id;
        @logActivity($conn, 'CREATE', $medicine_id, $medicineName, 'Admin', "Added new medicine: $medicineName");
        
        $_SESSION["success"] = "Medicine added successfully!";
        header("Location: ../read.php");
        exit();
    } else {
        $_SESSION["error"] = "Error adding medicine: " . $conn->error;
        header("Location: ../create.php");
        exit();
    }
}

$conn->close();
?>
