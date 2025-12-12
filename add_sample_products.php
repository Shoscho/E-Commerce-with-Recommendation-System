<?php
require_once 'config.php';

// Sample products data organized by category
$products_data = [
    'Apparel' => [
        [
            'name' => 'Classic Cotton T-Shirt',
            'description' => 'Comfortable and versatile classic cotton t-shirt perfect for everyday wear',
            'price' => 29.99,
            'category_slug' => 'apparel'
        ],
        [
            'name' => 'Slim Fit Formal Shirt',
            'description' => 'Professional slim fit formal shirt ideal for business and formal occasions',
            'price' => 59.99,
            'category_slug' => 'apparel'
        ],
        [
            'name' => 'Casual Hoodie',
            'description' => 'Cozy and stylish casual hoodie for relaxed comfort',
            'price' => 49.99,
            'category_slug' => 'apparel'
        ],
        [
            'name' => 'Premium Denim Jacket',
            'description' => 'High-quality denim jacket with timeless style and durability',
            'price' => 89.99,
            'category_slug' => 'apparel'
        ],
        [
            'name' => 'Checkered Flannel Shirt',
            'description' => 'Classic checkered flannel shirt perfect for casual outings',
            'price' => 44.99,
            'category_slug' => 'apparel'
        ]
    ],
    'Accessories' => [
        [
            'name' => 'Genuine Leather Belt',
            'description' => 'Premium genuine leather belt with elegant buckle design',
            'price' => 39.99,
            'category_slug' => 'accessories'
        ],
        [
            'name' => 'Minimalist Men\'s Wallet',
            'description' => 'Sleek minimalist wallet with RFID protection',
            'price' => 34.99,
            'category_slug' => 'accessories'
        ],
        [
            'name' => 'Stylish Baseball Cap',
            'description' => 'Classic baseball cap with adjustable strap',
            'price' => 24.99,
            'category_slug' => 'accessories'
        ],
        [
            'name' => 'Stainless Steel Bracelet',
            'description' => 'Durable stainless steel bracelet with modern design',
            'price' => 44.99,
            'category_slug' => 'accessories'
        ],
        [
            'name' => 'Travel Duffel Bag',
            'description' => 'Spacious travel duffel bag with multiple compartments',
            'price' => 79.99,
            'category_slug' => 'accessories'
        ]
    ],
    'Footwear' => [
        [
            'name' => 'Lightweight Running Sneakers',
            'description' => 'Comfortable lightweight sneakers designed for running and sports',
            'price' => 69.99,
            'category_slug' => 'footwear'
        ],
        [
            'name' => 'Classic Leather Oxford Shoes',
            'description' => 'Timeless leather oxford shoes for formal and professional wear',
            'price' => 99.99,
            'category_slug' => 'footwear'
        ],
        [
            'name' => 'Comfortable Casual Loafers',
            'description' => 'Relaxed and comfortable loafers for casual everyday wear',
            'price' => 59.99,
            'category_slug' => 'footwear'
        ],
        [
            'name' => 'Trendy High-Top Sneakers',
            'description' => 'Stylish high-top sneakers with modern design',
            'price' => 74.99,
            'category_slug' => 'footwear'
        ],
        [
            'name' => 'Summer Walking Sandals',
            'description' => 'Lightweight and breathable sandals perfect for summer',
            'price' => 34.99,
            'category_slug' => 'footwear'
        ]
    ],
    'Eyewear' => [
        [
            'name' => 'UV Protected Sunglasses',
            'description' => 'Premium sunglasses with 100% UV protection',
            'price' => 89.99,
            'category_slug' => 'eyewear'
        ],
        [
            'name' => 'Classic Optical Frames',
            'description' => 'Elegant optical frames suitable for prescription lenses',
            'price' => 79.99,
            'category_slug' => 'eyewear'
        ],
        [
            'name' => 'Aviator Sunglasses',
            'description' => 'Iconic aviator style sunglasses with timeless appeal',
            'price' => 84.99,
            'category_slug' => 'eyewear'
        ],
        [
            'name' => 'Anti-Blue Light Glasses',
            'description' => 'Protective glasses that reduce blue light exposure',
            'price' => 64.99,
            'category_slug' => 'eyewear'
        ],
        [
            'name' => 'Square Metal Frame',
            'description' => 'Modern square metal frame with contemporary design',
            'price' => 74.99,
            'category_slug' => 'eyewear'
        ]
    ],
    'Watches' => [
        [
            'name' => 'Luxury Leather Strap Watch',
            'description' => 'Elegant watch with premium leather strap and precise movement',
            'price' => 149.99,
            'category_slug' => 'watches'
        ],
        [
            'name' => 'Stainless Steel Analog Watch',
            'description' => 'Durable stainless steel watch with classic analog display',
            'price' => 129.99,
            'category_slug' => 'watches'
        ],
        [
            'name' => 'Digital Sports Watch',
            'description' => 'Feature-rich digital sports watch with multiple functions',
            'price' => 99.99,
            'category_slug' => 'watches'
        ],
        [
            'name' => 'Minimalist Black Dial Watch',
            'description' => 'Sleek minimalist watch with black dial and simple design',
            'price' => 119.99,
            'category_slug' => 'watches'
        ],
        [
            'name' => 'Chronograph Men\'s Watch',
            'description' => 'Professional chronograph watch with stopwatch functionality',
            'price' => 159.99,
            'category_slug' => 'watches'
        ]
    ],
    'Lifestyle' => [
        [
            'name' => 'Premium Men\'s Perfume',
            'description' => 'Luxurious men\'s fragrance with long-lasting scent',
            'price' => 69.99,
            'category_slug' => 'lifestyle'
        ],
        [
            'name' => 'Complete Grooming Kit',
            'description' => 'Comprehensive grooming kit with all essential tools',
            'price' => 54.99,
            'category_slug' => 'lifestyle'
        ],
        [
            'name' => 'Leather Travel Organizer',
            'description' => 'Premium leather organizer for travel and daily use',
            'price' => 79.99,
            'category_slug' => 'lifestyle'
        ],
        [
            'name' => 'Classic Snapback Cap',
            'description' => 'Versatile snapback cap with adjustable fit',
            'price' => 29.99,
            'category_slug' => 'lifestyle'
        ],
        [
            'name' => 'Reusable Water Bottle',
            'description' => 'Eco-friendly stainless steel reusable water bottle',
            'price' => 34.99,
            'category_slug' => 'lifestyle'
        ]
    ]
];

echo "<div style='padding: 30px; font-family: Arial; font-size: 16px;'>";
echo "<h2>Adding Sample Products to Database...</h2>";
echo "<hr>";

$total_added = 0;
$total_errors = 0;

foreach ($products_data as $category_name => $products) {
    echo "<h3 style='color: #2c3e50; margin-top: 20px;'>$category_name Category</h3>";
    
    // Get category ID
    $category_query = "SELECT id FROM categories WHERE name = ?";
    $stmt = $conn->prepare($category_query);
    $stmt->bind_param("s", $category_name);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();
    
    if (!$category) {
        echo "<p style='color: red;'>❌ Category '$category_name' not found in database</p>";
        continue;
    }
    
    $category_id = $category['id'];
    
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
            echo "<p style='color: orange;'>⚠️ Product already exists: $name</p>";
            continue;
        }
        
        // Insert product
        $insert_query = "INSERT INTO products (name, description, price, category_id, status, is_featured) VALUES (?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bind_param("ssdisi", $name, $description, $price, $category_id, $status, $is_featured);
        
        if ($insert_stmt->execute()) {
            echo "<p style='color: green;'>✅ Added: $name (BDT " . number_format($price, 2) . ")</p>";
            $total_added++;
        } else {
            echo "<p style='color: red;'>❌ Error adding $name: " . $conn->error . "</p>";
            $total_errors++;
        }
    }
}

echo "<hr>";
echo "<h3 style='color: green;'>✅ Process Complete!</h3>";
echo "<p><strong>Total Products Added:</strong> $total_added</p>";
echo "<p><strong>Errors:</strong> $total_errors</p>";
echo "<p style='margin-top: 20px;'>";
echo "<a href='admin/dashboard.php' style='background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Go to Admin Dashboard</a> ";
echo "<a href='index.php' style='background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Go to Homepage</a>";
echo "</p>";
echo "</div>";

$conn->close();
?>
