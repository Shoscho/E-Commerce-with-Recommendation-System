<?php
$conn = new mysqli('localhost', 'root', '', 'ecommerce_bd');
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<div style='padding: 20px; font-family: Arial;'>";
echo "<h2>Coupon Debug Information</h2>";
echo "<hr>";

// Check coupon details
$coupon_code = 'shoscho10';
$query = "SELECT * FROM coupons WHERE code = '$coupon_code'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $coupon = $result->fetch_assoc();
    echo "<h3>Coupon Found: shoscho10</h3>";
    echo "<table border='1' cellpadding='10' style='width: 100%;'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    foreach ($coupon as $key => $value) {
        echo "<tr><td><strong>$key</strong></td><td>";
        if ($value === null) {
            echo "<span style='color: red;'>NULL</span>";
        } elseif ($key === 'valid_from' || $key === 'valid_until') {
            echo $value . " <small>(Timestamp: " . strtotime($value) . ")</small>";
        } else {
            echo $value;
        }
        echo "</td></tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<h3>Validation Check:</h3>";
    
    // Check is_active
    echo "<p><strong>Is Active:</strong> " . ($coupon['is_active'] ? "✅ Yes" : "❌ No") . "</p>";
    
    // Check date validity
    echo "<p><strong>Date Validity:</strong></p>";
    $now = time();
    echo "<ul>";
    echo "<li>Current Time: " . date('Y-m-d H:i:s', $now) . " (Timestamp: $now)</li>";
    
    if ($coupon['valid_from']) {
        $valid_from = strtotime($coupon['valid_from']);
        echo "<li>Valid From: " . $coupon['valid_from'] . " (Timestamp: $valid_from)</li>";
        echo "<li>Valid From Check: " . ($valid_from <= $now ? "✅ PASS (started)" : "❌ FAIL (not started yet)") . "</li>";
    } else {
        echo "<li>Valid From: NULL (No start date restriction) ✅</li>";
    }
    
    if ($coupon['valid_until']) {
        $valid_until = strtotime($coupon['valid_until']);
        echo "<li>Valid Until: " . $coupon['valid_until'] . " (Timestamp: $valid_until)</li>";
        echo "<li>Valid Until Check: " . ($valid_until >= $now ? "✅ PASS (not expired)" : "❌ FAIL (expired)") . "</li>";
    } else {
        echo "<li>Valid Until: NULL (No expiry date restriction) ✅</li>";
    }
    echo "</ul>";
    
    // Check usage limit
    echo "<p><strong>Usage Limit:</strong></p>";
    echo "<ul>";
    echo "<li>Max Usage: " . $coupon['max_usage'] . "</li>";
    echo "<li>Current Usage: " . $coupon['current_usage'] . "</li>";
    if ($coupon['max_usage'] == -1) {
        echo "<li>Limit Check: ✅ PASS (unlimited usage)</li>";
    } else {
        echo "<li>Limit Check: " . ($coupon['current_usage'] < $coupon['max_usage'] ? "✅ PASS" : "❌ FAIL (limit reached)") . "</li>";
    }
    echo "</ul>";
    
    // Check minimum purchase amount
    echo "<p><strong>Minimum Purchase Amount:</strong> " . $coupon['min_purchase_amount'] . "</p>";
    echo "<p>Test with amount 59.99: " . (59.99 >= $coupon['min_purchase_amount'] ? "✅ PASS" : "❌ FAIL") . "</p>";
    
} else {
    echo "<p style='color: red;'><strong>❌ Coupon 'shoscho10' NOT FOUND in database!</strong></p>";
}

echo "<hr>";
echo "<h3>All Coupons in Database:</h3>";
$all_coupons = $conn->query("SELECT id, code, is_active, discount_type, discount_value, valid_from, valid_until FROM coupons");
if ($all_coupons->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='width: 100%;'>";
    echo "<tr><th>ID</th><th>Code</th><th>Active</th><th>Type</th><th>Value</th><th>Valid From</th><th>Valid Until</th></tr>";
    while ($row = $all_coupons->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['code'] . "</td>";
        echo "<td>" . ($row['is_active'] ? "Yes" : "No") . "</td>";
        echo "<td>" . $row['discount_type'] . "</td>";
        echo "<td>" . $row['discount_value'] . "</td>";
        echo "<td>" . ($row['valid_from'] ?? 'NULL') . "</td>";
        echo "<td>" . ($row['valid_until'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No coupons found in database</p>";
}

echo "</div>";
$conn->close();
?>
