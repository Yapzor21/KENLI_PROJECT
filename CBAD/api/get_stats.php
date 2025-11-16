<?php

include '../config/database.php';
include '../includes/auth_check.php';

header('Content-Type: application/json');

try {
    // Total medicines count
    $totalQuery = "SELECT COUNT(*) as total, COALESCE(SUM(quantity), 0) as totalQuantity FROM medicines";
    $totalResult = $conn->query($totalQuery);
    $totalRow = $totalResult->fetch_assoc();
    $totalMedicines = $totalRow['total'];
    $totalQuantity = $totalRow['totalQuantity'];
    
    // Low stock count
    $lowStockQuery = "SELECT COUNT(*) as count FROM medicines WHERE quantity <= 10";
    $lowStockResult = $conn->query($lowStockQuery);
    $lowStockRow = $lowStockResult->fetch_assoc();
    $lowStock = $lowStockRow['count'];
    
    // Expiring soon count
    $expiringQuery = "SELECT COUNT(*) as count FROM medicines WHERE expiry_date <= DATE_ADD(NOW(), INTERVAL 30 DAY) AND expiry_date > NOW()";
    $expiringResult = $conn->query($expiringQuery);
    $expiringRow = $expiringResult->fetch_assoc();
    $expiringSoon = $expiringRow['count'];
    
    // Category counts
    $categoryQuery = "SELECT category, COUNT(*) as count FROM medicines GROUP BY category";
    $categoryResult = $conn->query($categoryQuery);
    $categories = [];
    while ($row = $categoryResult->fetch_assoc()) {
        $categories[$row['category']] = $row['count'];
    }
    
    echo json_encode([
        'status' => 'success',
        'totalMedicines' => intval($totalMedicines),
        'totalQuantity' => intval($totalQuantity),
        'lowStock' => intval($lowStock),
        'expiringSoon' => intval($expiringSoon),
        'categories' => $categories
    ]);
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>
