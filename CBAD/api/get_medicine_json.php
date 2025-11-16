<?php

include '../config/database.php';
include '../includes/auth_check.php';

header('Content-Type: application/json');

try {
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    
    if ($action === 'all') {
        $query = "SELECT id, name, generic_name, category, quantity, price, expiry_date, created_at FROM medicines ORDER BY created_at DESC";
        $result = $conn->query($query);
        
        if (!$result) {
            throw new Exception("Database query error: " . $conn->error);
        }
        
        $medicines = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $medicines[] = $row;
            }
        }
        
        echo json_encode(['status' => 'success', 'data' => $medicines]);
        exit;
    } 
    elseif ($action === 'low_stock') {
        $threshold = isset($_GET['threshold']) ? intval($_GET['threshold']) : 10;
        $query = "SELECT * FROM medicines WHERE quantity <= $threshold ORDER BY quantity ASC";
        $result = $conn->query($query);
        
        if (!$result) {
            throw new Exception("Database query error: " . $conn->error);
        }
        
        $medicines = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $medicines[] = $row;
            }
        }
        
        echo json_encode(['status' => 'success', 'data' => $medicines, 'count' => count($medicines)]);
        exit;
    } 
    elseif ($action === 'expiring') {
        $days = isset($_GET['days']) ? intval($_GET['days']) : 30;
        $query = "SELECT * FROM medicines WHERE expiry_date <= DATE_ADD(NOW(), INTERVAL $days DAY) 
                  AND expiry_date > NOW() ORDER BY expiry_date ASC";
        $result = $conn->query($query);
        
        if (!$result) {
            throw new Exception("Database query error: " . $conn->error);
        }
        
        $medicines = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $medicines[] = $row;
            }
        }
        
        echo json_encode(['status' => 'success', 'data' => $medicines, 'count' => count($medicines)]);
        exit;
    }
    elseif ($action === 'by_id') {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $query = "SELECT * FROM medicines WHERE id = $id";
        $result = $conn->query($query);
        
        if (!$result) {
            throw new Exception("Database query error: " . $conn->error);
        }
        
        if ($result->num_rows > 0) {
            $medicine = $result->fetch_assoc();
            echo json_encode(['status' => 'success', 'data' => $medicine]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Medicine not found']);
        }
        exit;
    }
    else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        exit;
    }
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    exit;
}

$conn->close();
?>
