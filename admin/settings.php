<?php
require_once '../config.php';

if (!isSuperAdmin()) {
    redirect('../login.php');
}

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = sanitize($_POST['site_name'] ?? '');
    $currency = sanitize($_POST['currency'] ?? '');
    $tax_percentage = floatval($_POST['tax_percentage'] ?? 0);
    $vat_percentage = floatval($_POST['vat_percentage'] ?? 0);

    if (empty($site_name)) {
        $errors[] = 'Site Name is required';
    } else {
        // Update settings
        $update_queries = [
            "UPDATE settings SET setting_value = '$site_name' WHERE setting_key = 'site_name'",
            "UPDATE settings SET setting_value = '$currency' WHERE setting_key = 'currency'",
            "UPDATE settings SET setting_value = '$tax_percentage' WHERE setting_key = 'tax_percentage'",
            "UPDATE settings SET setting_value = '$vat_percentage' WHERE setting_key = 'vat_percentage'"
        ];

        $all_success = true;
        foreach ($update_queries as $query) {
            if (!$conn->query($query)) {
                $all_success = false;
                break;
            }
        }

        if ($all_success) {
            $success = true;
        } else {
            $errors[] = 'Settings update failed';
        }
    }
}

// Get current settings
$settings_query = "SELECT setting_key, setting_value FROM settings";
$settings_result = $conn->query($settings_query);
$settings = [];
while ($row = $settings_result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin</title>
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
                            <a class="nav-link active" href="settings.php">
                                <i class="fas fa-cog"></i> Settings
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
                    <h1 class="h2">Settings</h1>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Settings updated successfully.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <div>• <?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">General Settings</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label for="site_name" class="form-label">Site Name</label>
                                        <input type="text" class="form-control" id="site_name" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="currency" class="form-label">Currency</label>
                                        <input type="text" class="form-control" id="currency" name="currency" value="<?php echo htmlspecialchars($settings['currency'] ?? 'BDT'); ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="tax_percentage" class="form-label">Tax Percentage (%)</label>
                                        <input type="number" class="form-control" id="tax_percentage" name="tax_percentage" value="<?php echo $settings['tax_percentage'] ?? 0; ?>" step="0.01">
                                    </div>

                                    <div class="mb-3">
                                        <label for="vat_percentage" class="form-label">VAT Percentage (%)</label>
                                        <input type="number" class="form-control" id="vat_percentage" name="vat_percentage" value="<?php echo $settings['vat_percentage'] ?? 0; ?>" step="0.01">
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
