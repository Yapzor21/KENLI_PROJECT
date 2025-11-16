<?php

include '../config/database.php';
include 'auth_check.php';
include 'activity_log.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medicineId = intval($_POST["medicineId"]);
    $confirmDelete = $conn->real_escape_string($_POST["confirmDelete"]);
    

    if ($confirmDelete !== "DELETE") {
        $_SESSION["error"] = "Please type 'DELETE' to confirm!";
        header("Location: ../delete.php");
        exit();
    }
    
    
    $getQuery = "SELECT name FROM medicines WHERE id = $medicineId";
    $getResult = $conn->query($getQuery);
    
    if ($getResult->num_rows == 0) {
        $_SESSION["error"] = "Medicine not found!";
        header("Location: ../delete.php");
        exit();
    }
    
    $row = $getResult->fetch_assoc();
    $medicineName = $row['name'];
    
   
    @logActivity($conn, 'DELETE', $medicineId, $medicineName, 'Admin', "Deleted medicine: $medicineName");
    
 
    $query = "DELETE FROM medicines WHERE id = $medicineId";
    
    if ($conn->query($query) === TRUE) {
        $_SESSION["success"] = "Medicine deleted successfully!";
        header("Location: ../read.php");
        exit();
    } else {
        $_SESSION["error"] = "Error deleting medicine: " . $conn->error;
        header("Location: ../delete.php");
        exit();
    }
}

$conn->close();
?>
