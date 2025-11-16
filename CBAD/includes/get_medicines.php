<?php

include_once 'config/database.php';

function getAllMedicines($conn) {
    $query = "SELECT * FROM medicines ORDER BY created_at DESC";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $medicines = [];
        while ($row = $result->fetch_assoc()) {
            $medicines[] = $row;
        }
        return $medicines;
    }
    return [];
}

function getMedicineById($conn, $id) {
    $id = intval($id);
    $query = "SELECT * FROM medicines WHERE id = $id";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

function getLowStockMedicines($conn, $threshold = 10) {
    $query = "SELECT * FROM medicines WHERE quantity <= $threshold ORDER BY quantity ASC";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $medicines = [];
        while ($row = $result->fetch_assoc()) {
            $medicines[] = $row;
        }
        return $medicines;
    }
    return [];
}

function getExpiringMedicines($conn, $days = 30) {
    $query = "SELECT * FROM medicines WHERE expiry_date <= DATE_ADD(NOW(), INTERVAL $days DAY) 
              AND expiry_date > NOW() ORDER BY expiry_date ASC";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $medicines = [];
        while ($row = $result->fetch_assoc()) {
            $medicines[] = $row;
        }
        return $medicines;
    }
    return [];
}

function getMedicinesByCategory($conn, $category) {
    $category = $conn->real_escape_string($category);
    $query = "SELECT * FROM medicines WHERE category = '$category' ORDER BY name ASC";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $medicines = [];
        while ($row = $result->fetch_assoc()) {
            $medicines[] = $row;
        }
        return $medicines;
    }
    return [];
}
?>
