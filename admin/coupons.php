<?php
require_once '../config.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$message = '';
$error = '';
$action = isset($_GET['action']) ? $_GET['action'] : '';
$coupon_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$edit_coupon = null;

// Handle Add/Edit Coupon
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');
    $discount_type = $_POST['discount_type'] ?? 'percentage';
    $discount_value = floatval($_POST['discount_value'] ?? 0);
    $max_usage = intval($_POST['max_usage'] ?? -1);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $created_by = $_SESSION['user_id'] ?? 1;
    $valid_from = !empty($_POST['valid_from']) ? $_POST['valid_from'] : NULL;
    $valid_until = !empty($_POST['valid_until']) ? $_POST['valid_until'] : NULL;
    $min_purchase_amount = !empty($_POST['min_purchase_amount']) ? floatval($_POST['min_purchase_amount']) : 0;

    if (empty($code) || $discount_value <= 0) {
        $error = 'Coupon code and discount value are required';
    } else {
        if ($action === 'edit' && $coupon_id > 0) {
            // Update coupon
            $stmt = $conn->prepare("UPDATE coupons SET code = ?, discount_type = ?, discount_value = ?, max_usage = ?, is_active = ?, valid_from = ?, valid_until = ?, min_purchase_amount = ? WHERE id = ?");
            $stmt->bind_param("ssdiissdi", $code, $discount_type, $discount_value, $max_usage, $is_active, $valid_from, $valid_until, $min_purchase_amount, $coupon_id);
            if ($stmt->execute()) {
                $message = 'Coupon updated successfully!';
                $action = '';
                $coupon_id = 0;
            } else {
                $error = 'Error updating coupon: ' . $conn->error;
            }
        } else {
            // Add new coupon with created_by and date fields
            $stmt = $conn->prepare("INSERT INTO coupons (code, discount_type, discount_value, max_usage, is_active, created_by, valid_from, valid_until, min_purchase_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdiiissd", $code, $discount_type, $discount_value, $max_usage, $is_active, $created_by, $valid_from, $valid_until, $min_purchase_amount);
            if ($stmt->execute()) {
                $message = 'Coupon added successfully!';
                $action = '';
            } else {
                $error = 'Error adding coupon: ' . $conn->error;
            }
        }
    }
}

// Handle Delete Coupon
if (isset($_GET['delete']) && (int)$_GET['delete'] > 0) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM coupons WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = 'Coupon deleted successfully!';
    } else {
        $error = 'Error deleting coupon: ' . $conn->error;
    }
}

// Get coupons
$query = "SELECT * FROM coupons ORDER BY created_at DESC";
$result = $conn->query($query);
$coupons = [];
while ($row = $result->fetch_assoc()) {
    $coupons[] = $row;
}

// Get coupon for editing
if ($action === 'edit' && $coupon_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM coupons WHERE id = ?");
    $stmt->bind_param("i", $coupon_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_coupon = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coupons Management - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block bg-dark sidebar admin-sidebar">
                <div class="position-sticky pt-3">
                    <h5 class="text-white px-3 mb-4">Admin Panel</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-chart-line"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="products.php">
                                <i class="fas fa-box"></i> Products Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="orders.php">
                                <i class="fas fa-shopping-cart"></i> Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php">
                                <i class="fas fa-users"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="coupons.php">
                                <i class="fas fa-ticket-alt"></i> Coupons
                            </a>
                        </li>
                        <hr class="bg-secondary">
                        <li class="nav-item">
                            <a class="nav-link" href="../logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4 admin-content">
                <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Coupons Management</h1>
                    <?php if ($action !== 'edit'): ?>
                        <button class="btn btn-primary" onclick="window.location.href='coupons.php?action=add'">
                            <i class="fas fa-plus"></i> Add New Coupon
                        </button>
                    <?php else: ?>
                        <a href="coupons.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Messages -->
                <?php if ($message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Add/Edit Form -->
                <?php if ($action === 'add' || $action === 'edit'): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><?php echo $action === 'edit' ? 'Edit Coupon' : 'Add New Coupon'; ?></h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="<?php echo htmlspecialchars($action); ?>">
                                <input type="hidden" name="id" value="<?php echo $coupon_id; ?>">
                                
                                <div class="mb-3">
                                    <label for="code" class="form-label">Coupon Code *</label>
                                    <input type="text" class="form-control" id="code" name="code" required 
                                           value="<?php echo $edit_coupon ? htmlspecialchars($edit_coupon['code']) : ''; ?>">
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="discount_type" class="form-label">Discount Type *</label>
                                        <select class="form-select" id="discount_type" name="discount_type" required>
                                            <option value="percentage" <?php echo ($edit_coupon && $edit_coupon['discount_type'] === 'percentage') ? 'selected' : ''; ?>>Percentage (%)</option>
                                            <option value="fixed" <?php echo ($edit_coupon && $edit_coupon['discount_type'] === 'fixed') ? 'selected' : ''; ?>>Fixed Amount</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="discount_value" class="form-label">Discount Value *</label>
                                        <input type="number" class="form-control" id="discount_value" name="discount_value" step="0.01" required 
                                               value="<?php echo $edit_coupon ? htmlspecialchars($edit_coupon['discount_value']) : ''; ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="max_usage" class="form-label">Max Usage (-1 for unlimited)</label>
                                        <input type="number" class="form-control" id="max_usage" name="max_usage" 
                                               value="<?php echo $edit_coupon ? htmlspecialchars($edit_coupon['max_usage']) : '-1'; ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="min_purchase_amount" class="form-label">Minimum Purchase Amount</label>
                                        <input type="number" class="form-control" id="min_purchase_amount" name="min_purchase_amount" step="0.01"
                                               value="<?php echo $edit_coupon ? htmlspecialchars($edit_coupon['min_purchase_amount'] ?? 0) : '0'; ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="valid_from" class="form-label">Valid From (Optional)</label>
                                        <input type="datetime-local" class="form-control" id="valid_from" name="valid_from" 
                                               value="<?php echo $edit_coupon && $edit_coupon['valid_from'] ? date('Y-m-d H:i', strtotime($edit_coupon['valid_from'])) : ''; ?>">
                                        <small class="text-muted">Leave empty for no start date restriction</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="valid_until" class="form-label">Valid Until (Optional)</label>
                                        <input type="datetime-local" class="form-control" id="valid_until" name="valid_until" 
                                               value="<?php echo $edit_coupon && $edit_coupon['valid_until'] ? date('Y-m-d H:i', strtotime($edit_coupon['valid_until'])) : ''; ?>">
                                        <small class="text-muted">Leave empty for no expiry date</small>
                                    </div>
                                </div>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                           <?php echo ($edit_coupon && $edit_coupon['is_active']) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_active">
                                        Active
                                    </label>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Save Coupon
                                    </button>
                                    <a href="coupons.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Coupons Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Type</th>
                                        <th>Discount</th>
                                        <th>Usage</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($coupons) > 0): ?>
                                        <?php foreach ($coupons as $coupon): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($coupon['code']); ?></td>
                                                <td><?php echo $coupon['discount_type'] === 'percentage' ? 'Percentage' : 'Fixed'; ?></td>
                                                <td><?php echo $coupon['discount_type'] === 'percentage' ? $coupon['discount_value'] . '%' : formatPrice($coupon['discount_value']); ?></td>
                                                <td><?php echo $coupon['current_usage'] ?? 0; ?>/<?php echo $coupon['max_usage'] === -1 ? '∞' : $coupon['max_usage']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $coupon['is_active'] ? 'success' : 'secondary'; ?>">
                                                        <?php echo $coupon['is_active'] ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="coupons.php?action=edit&id=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="coupons.php?delete=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this coupon?');">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                No coupons found. <a href="coupons.php?action=add">Add one now</a>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
