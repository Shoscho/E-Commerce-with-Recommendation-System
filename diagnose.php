<?php
require_once 'config.php';

echo "<div style='padding: 30px; font-family: monospace; font-size: 14px; background: #1e1e1e; color: #d4d4d4;'>";
echo "<h2 style='color: #4ec9b0;'>🔍 Database Diagnostic Report</h2>";
echo "<hr style='border-color: #404040;'>";

// 1. Check categories table
echo "<h3 style='color: #569cd6;'>1. Categories Table</h3>";
$cat_query = "SELECT * FROM categories";
$cat_result = $conn->query($cat_query);
echo "<p>Total categories: <strong style='color: #ce9178;'>" . $cat_result->num_rows . "</strong></p>";
echo "<pre style='background: #252526; padding: 10px; border-radius: 5px; overflow-x: auto;'>";
while ($row = $cat_result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Name: " . $row['name'] . " | Slug: " . $row['slug'] . " | Active: " . $row['is_active'] . "\n";
}
echo "</pre>";

// 2. Check products table
echo "<h3 style='color: #569cd6;'>2. Products Table</h3>";
$prod_count = "SELECT COUNT(*) as total FROM products";
$prod_count_result = $conn->query($prod_count);
$count_row = $prod_count_result->fetch_assoc();
echo "<p>Total products: <strong style='color: #ce9178;'>" . $count_row['total'] . "</strong></p>";

if ($count_row['total'] > 0) {
    $prod_query = "SELECT p.id, p.name, p.price, p.status, p.category_id, c.name as cat_name, c.slug FROM products p LEFT JOIN categories c ON p.category_id = c.id LIMIT 10";
    $prod_result = $conn->query($prod_query);
    echo "<pre style='background: #252526; padding: 10px; border-radius: 5px; overflow-x: auto;'>";
    while ($row = $prod_result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Name: " . $row['name'] . " | Price: " . $row['price'] . " | Status: " . $row['status'] . " | Cat: " . ($row['cat_name'] ?? 'NULL') . " | Slug: " . ($row['slug'] ?? 'NULL') . "\n";
    }
    echo "</pre>";
} else {
    echo "<p style='color: #f48771;'><strong>⚠️ NO PRODUCTS FOUND IN DATABASE!</strong></p>";
}

// 3. Test the exact query from products.php
echo "<h3 style='color: #569cd6;'>3. Test Query (Apparel Category)</h3>";
$test_query = "SELECT p.*, c.name as category_name FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.status = 'active' AND c.slug = 'apparel'";
echo "<p>Query:</p>";
echo "<pre style='background: #252526; padding: 10px; border-radius: 5px; overflow-x: auto; color: #ce9178;'>$test_query</pre>";

$test_result = $conn->query($test_query);
if ($test_result) {
    echo "<p>Results: <strong style='color: #ce9178;'>" . $test_result->num_rows . "</strong></p>";
    if ($test_result->num_rows > 0) {
        echo "<pre style='background: #252526; padding: 10px; border-radius: 5px; overflow-x: auto;'>";
        while ($row = $test_result->fetch_assoc()) {
            echo "✅ " . $row['name'] . " (Price: " . $row['price'] . ")\n";
        }
        echo "</pre>";
    } else {
        echo "<p style='color: #f48771;'><strong>❌ No results for Apparel</strong></p>";
    }
} else {
    echo "<p style='color: #f48771;'><strong>❌ Query Error: " . $conn->error . "</strong></p>";
}

// 4. Check if Apparel category exists
echo "<h3 style='color: #569cd6;'>4. Check Apparel Category</h3>";
$apparel_query = "SELECT * FROM categories WHERE slug = 'apparel'";
$apparel_result = $conn->query($apparel_query);
if ($apparel_result->num_rows > 0) {
    $apparel = $apparel_result->fetch_assoc();
    echo "<p style='color: #4ec9b0;'>✅ Apparel category found:</p>";
    echo "<pre style='background: #252526; padding: 10px; border-radius: 5px;'>ID: " . $apparel['id'] . "\nName: " . $apparel['name'] . "\nSlug: " . $apparel['slug'] . "\nActive: " . $apparel['is_active'] . "</pre>";
    
    // Check products in Apparel
    $apparel_products = "SELECT COUNT(*) as total FROM products WHERE category_id = " . $apparel['id'];
    $apparel_prod_result = $conn->query($apparel_products);
    $apparel_prod_row = $apparel_prod_result->fetch_assoc();
    echo "<p>Products in Apparel: <strong style='color: #ce9178;'>" . $apparel_prod_row['total'] . "</strong></p>";
} else {
    echo "<p style='color: #f48771;'><strong>❌ Apparel category NOT found</strong></p>";
}

// 5. Show all categories with product counts
echo "<h3 style='color: #569cd6;'>5. All Categories with Product Counts</h3>";
$summary_query = "SELECT c.id, c.name, c.slug, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id, c.name, c.slug";
$summary_result = $conn->query($summary_query);
echo "<pre style='background: #252526; padding: 10px; border-radius: 5px; overflow-x: auto;'>";
while ($row = $summary_result->fetch_assoc()) {
    $status = ($row['product_count'] > 0) ? "✅" : "❌";
    echo "$status " . $row['name'] . " (Slug: " . $row['slug'] . ") - Products: " . $row['product_count'] . "\n";
}
echo "</pre>";

echo "<hr style='border-color: #404040;'>";
echo "<p style='margin-top: 20px;'>";
echo "<a href='FINAL_SETUP.php' style='background: #007acc; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-right: 10px;'>Run Setup Script</a>";
echo "<a href='index.php' style='background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Go to Homepage</a>";
echo "</p>";
echo "</div>";

$conn->close();
?>
