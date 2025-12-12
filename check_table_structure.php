<?php
$conn = new mysqli('localhost', 'root', '', 'ecommerce_bd');
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<div style='padding: 30px; font-family: Arial; font-size: 14px;'>";
echo "<h2>Database Structure Analysis</h2>";
echo "<hr>";

// Check products table structure
echo "<h3>Products Table Structure:</h3>";
$result = $conn->query("DESCRIBE products");
echo "<table border='1' cellpadding='10' style='width: 100%; margin-bottom: 20px;'>";
echo "<tr style='background: #333; color: white;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check categories table structure
echo "<h3>Categories Table Structure:</h3>";
$result = $conn->query("DESCRIBE categories");
echo "<table border='1' cellpadding='10' style='width: 100%; margin-bottom: 20px;'>";
echo "<tr style='background: #333; color: white;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check current data
echo "<h3>Current Data Status:</h3>";
$cat_count = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc();
$prod_count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc();
echo "<p>Categories: <strong>" . $cat_count['total'] . "</strong></p>";
echo "<p>Products: <strong>" . $prod_count['total'] . "</strong></p>";

// Show all categories
echo "<h3>All Categories:</h3>";
$result = $conn->query("SELECT * FROM categories");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='width: 100%;'>";
    echo "<tr style='background: #ddd;'><th>ID</th><th>Name</th><th>Slug</th><th>Active</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td><td>" . $row['slug'] . "</td><td>" . $row['is_active'] . "</td></tr>";
    }
    echo "</table>";
}

// Show first 5 products
echo "<h3>First 5 Products:</h3>";
$result = $conn->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id LIMIT 5");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='width: 100%;'>";
    echo "<tr style='background: #ddd;'><th>ID</th><th>Name</th><th>Price</th><th>Status</th><th>Category ID</th><th>Category Name</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['price'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "<td>" . $row['category_id'] . "</td>";
        echo "<td>" . ($row['cat_name'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'><strong>No products in database</strong></p>";
}

echo "<hr>";
echo "<p><a href='FINAL_SETUP.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Run Setup</a></p>";
echo "</div>";

$conn->close();
?>
