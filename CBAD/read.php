<?php
include 'includes/auth_check.php';
include 'includes/get_medicines.php';

// Fetch all medicines from database
$medicines = getAllMedicines($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Inventory - Medicine System</title>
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
                        <a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="create.php"><i class="fas fa-plus"></i> Add Medicine</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="read.php"><i class="fas fa-list"></i> View Inventory</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="update.php"><i class="fas fa-edit"></i> Update Medicine</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="delete.php"><i class="fas fa-trash"></i> Delete Medicine</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="dashboard-header">
                    <h2><i class="fas fa-list-alt me-2"></i>Medicine Inventory</h2>
                    <p class="text-muted">View and manage your medicine inventory</p>
                </div>
            </div>
        </div>

        <!-- Display success/error messages -->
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

        <div class="row">
            <div class="col-md-12">
                <div class="activity-card">
                    <div class="activity-header">
                        <h5><i class="fas fa-pills me-2"></i>All Medicines (<?php echo count($medicines); ?> records)</h5>
                        <div class="activity-actions">
                            <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                                <i class="fas fa-print me-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="activity-body">
                        <!-- Display medicines using PHP loop instead of JavaScript/DataTables -->
                        <?php if (count($medicines) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Medicine Name</th>
                                        <th>Generic Name</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Expiry Date</th>
                                  
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($medicines as $medicine): ?>
                                    <?php 
                                        $expiry_date = new DateTime($medicine['expiry_date']);
                                        $today = new DateTime();
                                        $interval = $today->diff($expiry_date);
                                        $days_remaining = $interval->format('%r%a');
                                        
                                        // Determine status badges
                                        if ($medicine['quantity'] <= 5) {
                                            $qty_badge = '<span class="badge bg-danger">Critical</span>';
                                        } elseif ($medicine['quantity'] <= 10) {
                                            $qty_badge = '<span class="badge bg-warning">Low</span>';
                                        } else {
                                            $qty_badge = '<span class="badge bg-success">Good</span>';
                                        }
                                        
                                        if ($days_remaining < 0) {
                                            $expiry_badge = '<span class="badge bg-danger">Expired</span>';
                                        } elseif ($days_remaining <= 30) {
                                            $expiry_badge = '<span class="badge bg-warning">Expiring Soon</span>';
                                        } else {
                                            $expiry_badge = '<span class="badge bg-success">Good</span>';
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($medicine['id']); ?></td>
                                        <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                                        <td><?php echo htmlspecialchars($medicine['generic_name']); ?></td>
                                        <td><?php echo htmlspecialchars($medicine['category']); ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($medicine['quantity']); ?></strong>
                                            <?php echo $qty_badge; ?>
                                        </td>
                                        <td>₱<?php echo number_format($medicine['price'], 2); ?></td>
                                        <td>
                                            <?php echo date('M d, Y', strtotime($medicine['expiry_date'])); ?>
                                            <?php echo $expiry_badge; ?>
                                        </td>
                             
                                        <td>
                                            <a href="update.php?id=<?php echo $medicine['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete.php?id=<?php echo $medicine['id']; ?>" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <!-- Show empty state when no medicines found -->
                        <div class="alert alert-info text-center" role="alert">
                            <i class="fas fa-inbox me-2"></i>
                            <strong>No medicines found.</strong> Start by <a href="create.php" class="alert-link">adding a new medicine</a>.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
