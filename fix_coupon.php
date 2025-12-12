<?php
require_once 'config.php';

if (!isAdmin()) {
    redirect('login.php');
}

$message = '';
$error = '';

// Fix coupon dates
if (isset($_POST['fix_coupons'])) {
    // Update all coupons to have valid dates
    $today = date('Y-m-d');
    $future = date('Y-m-d', strtotime('+1 year'));
    
    $update_query = "UPDATE coupons 
                     SET valid_from = '$today', 
                         valid_until = '$future'
                     WHERE valid_from IS NULL OR valid_from > '$today'";
    
    if ($conn->query($update_query)) {
        $message = 'All coupons have been updated with valid dates!';
    } else {
        $error = 'Error updating coupons: ' . $conn->error;
    }
}

// Get all coupons
$coupons_query = "SELECT * FROM coupons ORDER BY created_at DESC";
$coupons_result = $conn->query($coupons_query);
$coupons = [];
while ($row = $coupons_result->fetch_assoc()) {
    $coupons[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Coupon Dates - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-ticket-alt"></i> Fix Coupon Dates</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <div class="alert alert-info mb-4">
                            <h5><i class="fas fa-info-circle"></i> About Coupon Dates</h5>
                            <p class="mb-0">
                                If a coupon shows "Coupon is not yet valid (starts ...)", it means the <strong>valid_from</strong> date is set to a future date.
                                Click the button below to automatically fix all coupons by setting:
                            </p>
                            <ul class="mt-2 mb-0">
                                <li><strong>Valid From:</strong> Today's date</li>
                                <li><strong>Valid Until:</strong> 1 year from today</li>
                            </ul>
                        </div>

                        <form method="POST" class="mb-4">
                            <button type="submit" name="fix_coupons" class="btn btn-success btn-lg">
                                <i class="fas fa-wrench"></i> Fix All Coupon Dates
                            </button>
                        </form>

                        <h5 class="mb-3">Current Coupons:</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Code</th>
                                        <th>Type</th>
                                        <th>Value</th>
                                        <th>Valid From</th>
                                        <th>Valid Until</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($coupons as $coupon): ?>
                                        <?php
                                        $today = date('Y-m-d');
                                        $valid_from = $coupon['valid_from'] ? date('Y-m-d', strtotime($coupon['valid_from'])) : 'N/A';
                                        $valid_until = $coupon['valid_until'] ? date('Y-m-d', strtotime($coupon['valid_until'])) : 'N/A';
                                        
                                        $is_valid = true;
                                        $status_text = 'Valid';
                                        $status_class = 'success';
                                        
                                        if ($valid_from !== 'N/A' && $valid_from > $today) {
                                            $is_valid = false;
                                            $status_text = 'Not Yet Valid';
                                            $status_class = 'warning';
                                        } elseif ($valid_until !== 'N/A' && $valid_until < $today) {
                                            $is_valid = false;
                                            $status_text = 'Expired';
                                            $status_class = 'danger';
                                        }
                                        ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($coupon['code']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($coupon['discount_type']); ?></td>
                                            <td><?php echo htmlspecialchars($coupon['discount_value']); ?></td>
                                            <td><?php echo $valid_from; ?></td>
                                            <td><?php echo $valid_until; ?></td>
                                            <td><span class="badge bg-<?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <a href="admin/coupons.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Coupons
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
