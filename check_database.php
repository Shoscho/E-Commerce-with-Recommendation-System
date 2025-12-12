<?php
require_once 'config.php';

echo "<div style='padding: 30px; font-family: Arial; font-size: 16px;'>";
echo "<h2>Database Check</h2>";
echo "<hr>";

// Check categories
echo "<h3>Categories in Database:</h3>";
$cat_query = "SELECT id, name, slug FROM categories";
$cat_result = $conn->query($cat_query);
echo "<table border='1' cellpadding='10' style='width: 100%; margin-bottom: 20px;'>";
echo "<tr><th>ID</th><th>Name</th><th>Slug</th></tr>";
if ($cat_result->num_rows > 0) {
    while ($row = $cat_result->fetch_assoc()) {
        echo "<tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td><td>" . $row['slug'] . "</td></tr>";
    }
} else {
    echo "<tr><td colspan='3'>No categories found</td></tr>";
}
echo "</table>";

// Check products
echo "<h3>Products in Database:</h3>";
$prod_query = "SELECT p.id, p.name, p.price, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.category_id";
$prod_result = $conn->query($prod_query);
echo "<table border='1' cellpadding='10' style='width: 100%; margin-bottom: 20px;'>";
echo "<tr><th>ID</th><th>Product Name</th><th>Price</th><th>Category</th></tr>";
if ($prod_result->num_rows > 0) {
    while ($row = $prod_result->fetch_assoc()) {
        echo "<tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td><td>" . $row['price'] . "</td><td>" . ($row['category_name'] ?? 'N/A') . "</td></tr>";
    }
    echo "<tr style='background: #90EE90;'><td colspan='4'><strong>Total Products: " . $prod_result->num_rows . "</strong></td></tr>";
} else {
    echo "<tr><td colspan='4'>No products found</td></tr>";
}
echo "</table>";

// Test the query that products.php uses
echo "<h3>Test Query for Apparel Category:</h3>";
$test_query = "SELECT p.*, c.name as category_name FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.status = 'active' AND c.slug = 'apparel'";
$test_result = $conn->query($test_query);
echo "<p>Query: <code>$test_query</code></p>";
echo "<p>Results found: " . $test_result->num_rows . "</p>";
if ($test_result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='width: 100%;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Status</th></tr>";
    while ($row = $test_result->fetch_assoc()) {
        echo "<tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td><td>" . $row['price'] . "</td><td>" . $row['status'] . "</td></tr>";
    }
    echo "</table>";
}

echo "<hr>";
echo "<p><a href='setup_categories_and_products.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Run Setup Script</a></p>";
echo "</div>";

$conn->close();
?>
