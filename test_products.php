<?php
// Direct database test
$conn = new mysqli('localhost', 'root', '', 'ecommerce_bd');
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<div style='padding: 30px; font-family: Arial; font-size: 14px;'>";
echo "<h2>Direct Database Test</h2>";
echo "<hr>";

// 1. Count all products
$result = $conn->query("SELECT COUNT(*) as total FROM products");
$row = $result->fetch_assoc();
echo "<p><strong>Total Products in Database:</strong> " . $row['total'] . "</p>";

// 2. Show all products
echo "<h3>All Products:</h3>";
$result = $conn->query("SELECT p.id, p.name, p.price, p.status, p.category_id, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.id");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='width: 100%;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Status</th><th>Category ID</th><th>Category Name</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['price'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "<td>" . $row['category_id'] . "</td>";
        echo "<td>" . ($row['category'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'><strong>NO PRODUCTS FOUND!</strong></p>";
}

// 3. Show all categories
echo "<h3>All Categories:</h3>";
$result = $conn->query("SELECT * FROM categories");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='width: 100%;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Slug</th><th>Active</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['slug'] . "</td>";
        echo "<td>" . $row['is_active'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'><strong>NO CATEGORIES FOUND!</strong></p>";
}

// 4. Test the apparel query
echo "<h3>Test: Products with Apparel Category</h3>";
$result = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 'active' AND c.slug = 'apparel'");
echo "<p>Results: " . $result->num_rows . "</p>";
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='width: 100%;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['price'] . "</td>";
        echo "<td>" . $row['category_name'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<hr>";
echo "<p><a href='FINAL_SETUP.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Run Setup Script</a></p>";
echo "</div>";

$conn->close();
?>
