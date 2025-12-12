<?php
$conn = new mysqli('localhost', 'root', '', 'ecommerce_bd');
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<div style='padding: 20px; font-family: Arial; background: #f5f5f5;'>";
echo "<h2>Coupon Debug Information</h2>";
echo "<hr>";

$query = "SELECT * FROM coupons ORDER BY id DESC";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='15' style='width: 100%; background: white; border-collapse: collapse;'>";
    echo "<tr style='background: #333; color: white;'>";
    echo "<th>Code</th>";
    echo "<th>Type</th>";
    echo "<th>Discount</th>";
    echo "<th>Valid From</th>";
    echo "<th>Valid Until</th>";
    echo "<th>Max Usage</th>";
    echo "<th>Current Usage</th>";
    echo "<th>Min Purchase</th>";
    echo "<th>Active</th>";
    echo "<th>Status Check</th>";
    echo "</tr>";
    
    $now = time();
    $now_date = date('Y-m-d H:i:s', $now);
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td><strong>" . $row['code'] . "</strong></td>";
        echo "<td>" . $row['discount_type'] . "</td>";
        echo "<td>" . $row['discount_value'] . "</td>";
        echo "<td>" . ($row['valid_from'] ?? 'NULL') . "</td>";
        echo "<td>" . ($row['valid_until'] ?? 'NULL') . "</td>";
        echo "<td>" . $row['max_usage'] . "</td>";
        echo "<td>" . $row['current_usage'] . "</td>";
        echo "<td>" . ($row['min_purchase_amount'] ?? 'NULL') . "</td>";
        echo "<td>" . ($row['is_active'] ? "✅ Yes" : "❌ No") . "</td>";
        
        // Check validity
        $status = "✅ VALID";
        $details = [];
        
        if (!$row['is_active']) {
            $status = "❌ INACTIVE";
            $details[] = "Not active";
        }
        
        if (!empty($row['valid_from'])) {
            $valid_from = strtotime($row['valid_from']);
            if ($valid_from > $now) {
                $status = "❌ NOT YET VALID";
                $details[] = "Starts: " . $row['valid_from'];
            }
        }
        
        if (!empty($row['valid_until'])) {
            $valid_until = strtotime($row['valid_until']);
            if ($valid_until < $now) {
                $status = "❌ EXPIRED";
                $details[] = "Expired: " . $row['valid_until'];
            }
        }
        
        if ($row['max_usage'] != -1 && $row['current_usage'] >= $row['max_usage']) {
            $status = "❌ USAGE LIMIT REACHED";
            $details[] = "Used " . $row['current_usage'] . "/" . $row['max_usage'];
        }
        
        echo "<td>" . $status;
        if (!empty($details)) {
            echo "<br><small style='color: red;'>" . implode("<br>", $details) . "</small>";
        }
        echo "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<hr>";
    echo "<p><strong>Current Server Time:</strong> " . $now_date . " (Timestamp: " . $now . ")</p>";
    
} else {
    echo "<p>No coupons found</p>";
}

echo "</div>";
$conn->close();
?>
