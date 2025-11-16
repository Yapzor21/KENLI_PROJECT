<?php
include __DIR__ . '/includes/auth_check.php';
include __DIR__ . '/config/database.php';


$totalQuery = "SELECT COUNT(*) as total, COALESCE(SUM(quantity), 0) as totalQuantity FROM medicines";
$totalResult = $conn->query($totalQuery);
$totalRow = $totalResult->fetch_assoc();
$totalMedicines = $totalRow['total'];
$totalQuantity = $totalRow['totalQuantity'];


$lowStockQuery = "SELECT COUNT(*) as count FROM medicines WHERE quantity <= 10";
$lowStockResult = $conn->query($lowStockQuery);
$lowStockRow = $lowStockResult->fetch_assoc();
$lowStock = $lowStockRow['count'];


$expiringQuery = "SELECT COUNT(*) as count FROM medicines WHERE expiry_date <= DATE_ADD(NOW(), INTERVAL 30 DAY) AND expiry_date > NOW()";
$expiringResult = $conn->query($expiringQuery);
$expiringRow = $expiringResult->fetch_assoc();
$expiringSoon = $expiringRow['count'];


$categoryQuery = "SELECT category, COUNT(*) as count FROM medicines GROUP BY category";
$categoryResult = $conn->query($categoryQuery);
$categories = [];
while ($row = $categoryResult->fetch_assoc()) {
    $categories[$row['category']] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine Inventory Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php"><i class="fas fa-capsules me-2"></i>Medicine Inventory</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="create.php"><i class="fas fa-plus"></i> Add Medicine</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="read.php"><i class="fas fa-list"></i> View Inventory</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="update.php"><i class="fas fa-edit"></i> Update Medicine</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="delete.php"><i class="fas fa-trash"></i> Delete Medicine</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION["username"] ?? "User"); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="dashboard-header">
                    <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
                    <p class="text-muted">Welcome to your Medicine Inventory Control Panel</p>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if (isset($_SESSION["success"])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION["success"]; unset($_SESSION["success"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION["error"])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION["error"]; unset($_SESSION["error"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-card-content">
                        <div class="stat-card-icon bg-primary">
                            <i class="fas fa-pills"></i>
                        </div>
                        <div class="stat-card-info">
                            <h5 class="stat-card-title">Total Medicines</h5>
                            <h2 class="stat-card-value"><?php echo $totalMedicines; ?></h2>
                            <p class="stat-card-desc">Items in inventory</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-card-content">
                        <div class="stat-card-icon bg-info">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <div class="stat-card-info">
                            <h5 class="stat-card-title">Total Quantity</h5>
                            <h2 class="stat-card-value"><?php echo $totalQuantity; ?></h2>
                            <p class="stat-card-desc">Units in stock</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-card-content">
                        <div class="stat-card-icon bg-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-card-info">
                            <h5 class="stat-card-title">Low Stock</h5>
                            <h2 class="stat-card-value"><?php echo $lowStock; ?></h2>
                            <p class="stat-card-desc">Items needing restock</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-card-content">
                        <div class="stat-card-icon bg-danger">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <div class="stat-card-info">
                            <h5 class="stat-card-title">Expiring Soon</h5>
                            <h2 class="stat-card-value"><?php echo $expiringSoon; ?></h2>
                            <p class="stat-card-desc">Items expiring in 30 days</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Medicine Categories Overview</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php
                            $categoryConfig = [
                                'Antibiotics' => ['icon' => 'fa-tablets', 'color' => 'primary'],
                                'Analgesics' => ['icon' => 'fa-capsules', 'color' => 'success'],
                                'Antiviral' => ['icon' => 'fa-pills', 'color' => 'warning'],
                                'Others' => ['icon' => 'fa-prescription-bottle', 'color' => 'danger']
                            ];
                            
                            foreach ($categoryConfig as $category => $config) {
                                $count = isset($categories[$category]) ? $categories[$category] : 0;
                                ?>
                                <div class="col-md-3 mb-3">
                                    <div class="category-box border rounded p-3 text-center">
                                        <i class="fas <?php echo $config['icon']; ?> fa-2x text-<?php echo $config['color']; ?> mb-2"></i>
                                        <h6 class="mb-2"><?php echo $category; ?></h6>
                                        <h3 class="mb-0"><?php echo $count; ?></h3>
                                        <small class="text-muted">Items</small>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
