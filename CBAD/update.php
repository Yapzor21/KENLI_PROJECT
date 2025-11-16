<?php
include './includes/auth_check.php';
include './config/database.php';

$medicine = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM medicines WHERE id = $id";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        $medicine = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Medicine - Inventory System</title>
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
                        <a class="nav-link" href="read.php"><i class="fas fa-list"></i> View Inventory</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="update.php"><i class="fas fa-edit"></i> Update Medicine</a>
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
                    <h2><i class="fas fa-edit me-2"></i>Update Medicine</h2>
                    <p class="text-muted">Modify medicine information</p>
                </div>
            </div>
        </div>

        <!-- Added success/error message display -->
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
                    <div class="activity-body">
                        <?php if ($medicine): ?>
                        <form id="updateMedicineForm" action="includes/update_medicine.php" method="POST">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="medicineId" class="form-label">Medicine ID</label>
                                        <input type="number" class="form-control" id="medicineId" name="medicineId" value="<?php echo $medicine['id']; ?>" readonly>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="medicineName" class="form-label">Medicine Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="medicineName" name="medicineName" value="<?php echo htmlspecialchars($medicine['name']); ?>" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="genericName" class="form-label">Generic Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="genericName" name="genericName" value="<?php echo htmlspecialchars($medicine['generic_name']); ?>" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                        <select class="form-select" id="category" name="category" required>
                                            <option value="antibiotics" <?php echo $medicine['category'] == 'antibiotics' ? 'selected' : ''; ?>>Antibiotics</option>
                                            <option value="analgesics" <?php echo $medicine['category'] == 'analgesics' ? 'selected' : ''; ?>>Analgesics</option>
                                            <option value="antiviral" <?php echo $medicine['category'] == 'antiviral' ? 'selected' : ''; ?>>Antiviral</option>
                                            <option value="others" <?php echo $medicine['category'] == 'others' ? 'selected' : ''; ?>>Others</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="quantity" name="quantity" value="<?php echo $medicine['quantity']; ?>" required min="0">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" class="form-control" id="price" name="price" value="<?php echo $medicine['price']; ?>" step="0.01" required min="0">
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="expiryDate" class="form-label">Expiry Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="expiryDate" name="expiryDate" value="<?php echo $medicine['expiry_date']; ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($medicine['description'] ?? ''); ?></textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-outline-secondary me-2" onclick="window.location.href='read.php'">Cancel</button>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-2"></i>Update Medicine
                                </button>
                            </div>
                        </form>
                        <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>Please select a medicine from the inventory to update.
                            <a href="read.php" class="alert-link">View Inventory</a>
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
