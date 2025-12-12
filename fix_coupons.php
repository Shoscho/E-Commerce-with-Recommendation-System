<?php
$conn = new mysqli('localhost', 'root', '', 'ecommerce_bd');
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<div style='padding: 20px; font-family: Arial; background: #f5f5f5;'>";
echo "<h2>Fixing Coupons</h2>";
echo "<hr>";

// Fix coupons with invalid dates
$update_query = "UPDATE coupons SET valid_from = NULL, valid_until = NULL WHERE valid_from = '0000-00-00 00:00:00' OR valid_until = '0000-00-00 00:00:00' OR valid_from = '' OR valid_until = ''";

if ($conn->query($update_query)) {
    echo "<p style='color: green;'><strong>✅ Successfully fixed invalid dates!</strong></p>";
} else {
    echo "<p style='color: red;'><strong>❌ Error: " . $conn->error . "</strong></p>";
}

// Also ensure all coupons are active and have proper defaults
$update_query2 = "UPDATE coupons SET is_active = 1, max_usage = -1, min_purchase_amount = 0 WHERE is_active = 0 OR max_usage IS NULL OR min_purchase_amount IS NULL";

if ($conn->query($update_query2)) {
    echo "<p style='color: green;'><strong>✅ Set default values for all coupons!</strong></p>";
} else {
    echo "<p style='color: red;'><strong>❌ Error: " . $conn->error . "</strong></p>";
}

echo "<hr>";
echo "<h3>Current Coupons Status:</h3>";

$query = "SELECT id, code, discount_type, discount_value, max_usage, current_usage, min_purchase_amount, is_active, valid_from, valid_until FROM coupons ORDER BY id DESC";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='width: 100%; background: white; border-collapse: collapse;'>";
    echo "<tr style='background: #333; color: white;'>";
    echo "<th>Code</th>";
    echo "<th>Type</th>";
    echo "<th>Discount</th>";
    echo "<th>Max Usage</th>";
    echo "<th>Min Purchase</th>";
    echo "<th>Active</th>";
    echo "<th>Valid From</th>";
    echo "<th>Valid Until</th>";
    echo "</tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td><strong>" . $row['code'] . "</strong></td>";
        echo "<td>" . $row['discount_type'] . "</td>";
        echo "<td>" . $row['discount_value'] . "</td>";
        echo "<td>" . ($row['max_usage'] == -1 ? "Unlimited" : $row['max_usage']) . "</td>";
        echo "<td>" . CURRENCY_SYMBOL . number_format($row['min_purchase_amount'], 2) . "</td>";
        echo "<td>" . ($row['is_active'] ? "✅ Yes" : "❌ No") . "</td>";
        echo "<td>" . ($row['valid_from'] ? $row['valid_from'] : "No restriction") . "</td>";
        echo "<td>" . ($row['valid_until'] ? $row['valid_until'] : "No restriction") . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "<p>No coupons found</p>";
}

echo "<hr>";
echo "<p><a href='checkout.php' style='color: blue; text-decoration: none;'>← Back to Checkout</a></p>";
echo "</div>";

$conn->close();
?>
