<?php

include '../config/database.php';
include 'auth_check.php';
include 'activity_log.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medicineId = intval($_POST["medicineId"]);
    $medicineName = $conn->real_escape_string($_POST["medicineName"]);
    $genericName = $conn->real_escape_string($_POST["genericName"]);
    $category = $conn->real_escape_string($_POST["category"]);
    $quantity = intval($_POST["quantity"]);
    $price = floatval($_POST["price"]);
    $expiryDate = $conn->real_escape_string($_POST["expiryDate"]);
    $description = $conn->real_escape_string($_POST["description"]);
    

    if (empty($medicineId) || empty($medicineName) || empty($genericName) || empty($category) || empty($quantity) || empty($price) || empty($expiryDate)) {
        $_SESSION["error"] = "All required fields must be filled!";
        header("Location: /update.php?id=$medicineId");
        exit();
    }
    
   
    $checkQuery = "SELECT name FROM medicines WHERE id = $medicineId";
    $checkResult = $conn->query($checkQuery);
    
    if ($checkResult->num_rows == 0) {
        $_SESSION["error"] = "Medicine not found!";
        header("Location: /update.php");
        exit();
    }
    
    $query = "UPDATE medicines SET 
              name = '$medicineName', 
              generic_name = '$genericName', 
              category = '$category', 
              quantity = $quantity, 
              price = $price, 
              expiry_date = '$expiryDate', 
              description = '$description',
              updated_at = NOW()
              WHERE id = $medicineId";
    
    if ($conn->query($query) === TRUE) {
        @logActivity($conn, 'UPDATE', $medicineId, $medicineName, 'Admin', "Updated medicine: $medicineName");
        
        $_SESSION["success"] = "Medicine updated successfully!";
        header("Location: ../read.php");
        exit();
    } else {
        $_SESSION["error"] = "Error updating medicine: " . $conn->error;
        header("Location: /update.php?id=$medicineId");
        exit();
    }
}

$conn->close();
?>
