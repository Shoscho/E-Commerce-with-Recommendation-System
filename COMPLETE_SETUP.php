<?php
require_once 'config.php';

echo "<div style='padding: 30px; font-family: Arial; font-size: 16px; background: #f5f5f5;'>";
echo "<h2>✅ Complete Setup - Categories & Products</h2>";
echo "<hr>";

// Step 1: Ensure admin user exists
echo "<h3 style='color: #2c3e50;'>Step 1: Checking Admin User</h3>";

$admin_email = 'admin@shoscho.com';
$admin_check = "SELECT id FROM users WHERE email = ?";
$admin_stmt = $conn->prepare($admin_check);
$admin_stmt->bind_param("s", $admin_email);
$admin_stmt->execute();
$admin_result = $admin_stmt->get_result();

$admin_id = null;

if ($admin_result->num_rows > 0) {
    $admin_row = $admin_result->fetch_assoc();
    $admin_id = $admin_row['id'];
    echo "<p style='color: green;'>✅ Admin user found (ID: $admin_id)</p>";
} else {
    // Create admin user
    $admin_name = 'Admin';
    $admin_password = password_hash('Shoscho@123', PASSWORD_BCRYPT);
    $admin_role = 'super_admin';
    
    $insert_admin = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_admin);
    $insert_stmt->bind_param("ssss", $admin_name, $admin_email, $admin_password, $admin_role);
    
    if ($insert_stmt->execute()) {
        $admin_id = $conn->insert_id;
        echo "<p style='color: green;'>✅ Admin user created (ID: $admin_id)</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating admin user: " . $conn->error . "</p>";
        die();
    }
}

echo "<hr>";
echo "<h3 style='color: #2c3e50;'>Step 2: Creating Categories</h3>";

$categories_to_create = [
    ['name' => 'Apparel', 'slug' => 'apparel', 'description' => 'Premium clothing & fashion wear'],
    ['name' => 'Accessories', 'slug' => 'accessories', 'description' => 'Jewelry, bags & stylish accessories'],
    ['name' => 'Footwear', 'slug' => 'footwear', 'description' => 'Shoes, sneakers & casual wear'],
    ['name' => 'Eyewear', 'slug' => 'eyewear', 'description' => 'Sunglasses & optical frames'],
    ['name' => 'Watches', 'slug' => 'watches', 'description' => 'Premium watches & timepieces'],
    ['name' => 'Lifestyle', 'slug' => 'lifestyle', 'description' => 'Lifestyle products & accessories']
];

$category_ids = [];

foreach ($categories_to_create as $cat) {
    $check_query = "SELECT id FROM categories WHERE slug = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("s", $cat['slug']);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $category_ids[$cat['name']] = $row['id'];
        echo "<p style='color: orange;'>⚠️ Category exists: <strong>" . $cat['name'] . "</strong></p>";
    } else {
        $insert_query = "INSERT INTO categories (name, slug, description, is_active) VALUES (?, ?, ?, 1)";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bind_param("sss", $cat['name'], $cat['slug'], $cat['description']);
        
        if ($insert_stmt->execute()) {
            $category_ids[$cat['name']] = $conn->insert_id;
            echo "<p style='color: green;'>✅ Created: <strong>" . $cat['name'] . "</strong></p>";
        } else {
            echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
        }
    }
}

echo "<hr>";
echo "<h3 style='color: #2c3e50;'>Step 3: Adding Products</h3>";

$products_data = [
    'Apparel' => [
        ['name' => 'Classic Cotton T-Shirt', 'description' => 'Comfortable and versatile classic cotton t-shirt perfect for everyday wear', 'price' => 29.99],
        ['name' => 'Slim Fit Formal Shirt', 'description' => 'Professional slim fit formal shirt ideal for business and formal occasions', 'price' => 59.99],
        ['name' => 'Casual Hoodie', 'description' => 'Cozy and stylish casual hoodie for relaxed comfort', 'price' => 49.99],
        ['name' => 'Premium Denim Jacket', 'description' => 'High-quality denim jacket with timeless style and durability', 'price' => 89.99],
        ['name' => 'Checkered Flannel Shirt', 'description' => 'Classic checkered flannel shirt perfect for casual outings', 'price' => 44.99]
    ],
    'Accessories' => [
        ['name' => 'Genuine Leather Belt', 'description' => 'Premium genuine leather belt with elegant buckle design', 'price' => 39.99],
        ['name' => 'Minimalist Men\'s Wallet', 'description' => 'Sleek minimalist wallet with RFID protection', 'price' => 34.99],
        ['name' => 'Stylish Baseball Cap', 'description' => 'Classic baseball cap with adjustable strap', 'price' => 24.99],
        ['name' => 'Stainless Steel Bracelet', 'description' => 'Durable stainless steel bracelet with modern design', 'price' => 44.99],
        ['name' => 'Travel Duffel Bag', 'description' => 'Spacious travel duffel bag with multiple compartments', 'price' => 79.99]
    ],
    'Footwear' => [
        ['name' => 'Lightweight Running Sneakers', 'description' => 'Comfortable lightweight sneakers designed for running and sports', 'price' => 69.99],
        ['name' => 'Classic Leather Oxford Shoes', 'description' => 'Timeless leather oxford shoes for formal and professional wear', 'price' => 99.99],
        ['name' => 'Comfortable Casual Loafers', 'description' => 'Relaxed and comfortable loafers for casual everyday wear', 'price' => 59.99],
        ['name' => 'Trendy High-Top Sneakers', 'description' => 'Stylish high-top sneakers with modern design', 'price' => 74.99],
        ['name' => 'Summer Walking Sandals', 'description' => 'Lightweight and breathable sandals perfect for summer', 'price' => 34.99]
    ],
    'Eyewear' => [
        ['name' => 'UV Protected Sunglasses', 'description' => 'Premium sunglasses with 100% UV protection', 'price' => 89.99],
        ['name' => 'Classic Optical Frames', 'description' => 'Elegant optical frames suitable for prescription lenses', 'price' => 79.99],
        ['name' => 'Aviator Sunglasses', 'description' => 'Iconic aviator style sunglasses with timeless appeal', 'price' => 84.99],
        ['name' => 'Anti-Blue Light Glasses', 'description' => 'Protective glasses that reduce blue light exposure', 'price' => 64.99],
        ['name' => 'Square Metal Frame', 'description' => 'Modern square metal frame with contemporary design', 'price' => 74.99]
    ],
    'Watches' => [
        ['name' => 'Luxury Leather Strap Watch', 'description' => 'Elegant watch with premium leather strap and precise movement', 'price' => 149.99],
        ['name' => 'Stainless Steel Analog Watch', 'description' => 'Durable stainless steel watch with classic analog display', 'price' => 129.99],
        ['name' => 'Digital Sports Watch', 'description' => 'Feature-rich digital sports watch with multiple functions', 'price' => 99.99],
        ['name' => 'Minimalist Black Dial Watch', 'description' => 'Sleek minimalist watch with black dial and simple design', 'price' => 119.99],
        ['name' => 'Chronograph Men\'s Watch', 'description' => 'Professional chronograph watch with stopwatch functionality', 'price' => 159.99]
    ],
    'Lifestyle' => [
        ['name' => 'Premium Men\'s Perfume', 'description' => 'Luxurious men\'s fragrance with long-lasting scent', 'price' => 69.99],
        ['name' => 'Complete Grooming Kit', 'description' => 'Comprehensive grooming kit with all essential tools', 'price' => 54.99],
        ['name' => 'Leather Travel Organizer', 'description' => 'Premium leather organizer for travel and daily use', 'price' => 79.99],
        ['name' => 'Classic Snapback Cap', 'description' => 'Versatile snapback cap with adjustable fit', 'price' => 29.99],
        ['name' => 'Reusable Water Bottle', 'description' => 'Eco-friendly stainless steel reusable water bottle', 'price' => 34.99]
    ]
];

$total_added = 0;
$total_skipped = 0;

foreach ($products_data as $category_name => $products) {
    if (!isset($category_ids[$category_name])) {
        echo "<p style='color: red;'>❌ Category not found: $category_name</p>";
        continue;
    }
    
    $category_id = $category_ids[$category_name];
    echo "<p style='font-weight: bold; color: #2c3e50; margin-top: 15px;'>📦 $category_name:</p>";
    
    foreach ($products as $product) {
        $name = $product['name'];
        $description = $product['description'];
        $price = $product['price'];
        $status = 'active';
        $is_featured = 0;
        
        // Check if product already exists
        $check_query = "SELECT id FROM products WHERE name = ? AND category_id = ?";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bind_param("si", $name, $category_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            echo "<p style='color: orange; margin-left: 20px;'>⚠️ Already exists: $name</p>";
            $total_skipped++;
            continue;
        }
        
        // Insert product with admin user ID
        $insert_query = "INSERT INTO products (name, description, price, category_id, status, is_featured, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bind_param("ssdisii", $name, $description, $price, $category_id, $status, $is_featured, $admin_id);
        
        if ($insert_stmt->execute()) {
            echo "<p style='color: green; margin-left: 20px;'>✅ $name - BDT " . number_format($price, 2) . "</p>";
            $total_added++;
        } else {
            echo "<p style='color: red; margin-left: 20px;'>❌ Error: $name - " . $conn->error . "</p>";
        }
    }
}

echo "<hr>";
echo "<h3 style='color: green;'>✅ Setup Complete!</h3>";
echo "<p><strong>Products Added:</strong> $total_added</p>";
echo "<p><strong>Products Skipped:</strong> $total_skipped</p>";

// Verification
echo "<hr>";
echo "<h3 style='color: #2c3e50;'>Verification:</h3>";
$verify_query = "SELECT c.name, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id, c.name";
$verify_result = $conn->query($verify_query);

echo "<table border='1' cellpadding='10' style='width: 100%; margin-bottom: 20px;'>";
echo "<tr style='background: #2c3e50; color: white;'><th>Category</th><th>Products</th></tr>";
while ($row = $verify_result->fetch_assoc()) {
    $bg = ($row['product_count'] > 0) ? '#90EE90' : '#FFB6C6';
    echo "<tr style='background: $bg;'><td>" . $row['name'] . "</td><td>" . $row['product_count'] . "</td></tr>";
}
echo "</table>";

echo "<hr>";
echo "<p style='margin-top: 20px;'>";
echo "<a href='index.php' style='background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-right: 10px;'>Go to Homepage</a>";
echo "<a href='products.php?category=apparel' style='background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>View Apparel</a>";
echo "</p>";
echo "</div>";

$conn->close();
?>
