<?php
require_once 'config.php';

// Check if reviews already exist
$check_query = "SELECT COUNT(*) as count FROM reviews";
$check_result = $conn->query($check_query);
$review_count = $check_result->fetch_assoc()['count'];

if ($review_count > 0) {
    // Reviews already exist, redirect to home
    header('Location: index.php');
    exit;
}

// Get or create test users
$users_query = "SELECT id FROM users WHERE role = 'user' LIMIT 10";
$users_result = $conn->query($users_query);
$user_ids = [];
while ($row = $users_result->fetch_assoc()) {
    $user_ids[] = $row['id'];
}

// If we don't have enough users, create them
if (count($user_ids) < 10) {
    $test_users = [
        ['Sarah Johnson', 'sarah.johnson@email.com'],
        ['Michael Chen', 'michael.chen@email.com'],
        ['Emma Williams', 'emma.williams@email.com'],
        ['David Brown', 'david.brown@email.com'],
        ['Lisa Anderson', 'lisa.anderson@email.com'],
        ['James Wilson', 'james.wilson@email.com'],
        ['Maria Garcia', 'maria.garcia@email.com'],
        ['Robert Taylor', 'robert.taylor@email.com'],
        ['Jennifer Lee', 'jennifer.lee@email.com'],
        ['Christopher Martinez', 'christopher.martinez@email.com']
    ];

    foreach ($test_users as $user) {
        $check_query = "SELECT id FROM users WHERE email = '{$user[1]}'";
        $check_result = $conn->query($check_query);
        
        if ($check_result->num_rows === 0) {
            $hashed_password = password_hash('password123', PASSWORD_BCRYPT);
            $insert_query = "INSERT INTO users (name, email, password, role) VALUES ('{$user[0]}', '{$user[1]}', '$hashed_password', 'user')";
            $conn->query($insert_query);
        }
    }

    // Refresh user IDs
    $users_result = $conn->query("SELECT id FROM users WHERE role = 'user' LIMIT 10");
    $user_ids = [];
    while ($row = $users_result->fetch_assoc()) {
        $user_ids[] = $row['id'];
    }
}

// Get product IDs
$products_query = "SELECT id FROM products WHERE status = 'active' LIMIT 10";
$products_result = $conn->query($products_query);
$product_ids = [];
while ($row = $products_result->fetch_assoc()) {
    $product_ids[] = $row['id'];
}

if (!empty($product_ids) && !empty($user_ids)) {
    // Fake 5-star reviews
    $fake_reviews = [
        ['Absolutely Amazing Quality!', 'This product exceeded my expectations! The quality is outstanding and the delivery was super fast. Highly recommend to everyone. Will definitely buy again!'],
        ['Best Purchase Ever!', 'I am so impressed with this product. The craftsmanship is excellent and it looks even better in person. Customer service was also very helpful. 5 stars!'],
        ['Perfect! Exactly What I Wanted', 'This is exactly what I was looking for. Great value for money, excellent quality, and fast shipping. Highly satisfied with my purchase!'],
        ['Outstanding Product!', 'Fantastic product! The quality is premium, the design is beautiful, and the packaging was secure. Very happy with this purchase. Recommended!'],
        ['Excellent Service and Quality', 'From ordering to delivery, everything was perfect. The product quality is amazing and the customer service team was very responsive. Definitely buying more!'],
        ['Worth Every Penny!', 'This product is worth every penny. The quality is exceptional, the design is stylish, and it arrived on time. Very satisfied customer here!'],
        ['Highly Recommended!', 'I cannot recommend this product enough! It\'s high quality, looks amazing, and the price is very reasonable. Best shopping experience ever!'],
        ['Perfect Quality and Fast Delivery', 'Amazing product with excellent quality. Delivery was faster than expected. The packaging was perfect and the product arrived in pristine condition. Highly satisfied!'],
        ['Best in Class!', 'This is definitely the best product in its class. The quality is superior, the design is elegant, and the value is unbeatable. Highly recommend!'],
        ['Fantastic Experience!', 'From browsing to checkout to delivery, everything was fantastic. The product quality is excellent and the customer service is outstanding. Will shop again!'],
        ['Absolutely Love It!', 'I absolutely love this product! The quality is premium, it looks beautiful, and it arrived quickly. Very happy with my purchase. Highly recommended!'],
        ['Perfect Choice!', 'This was the perfect choice! The product quality is amazing, the design is stylish, and the price is fair. Very satisfied customer. Will definitely buy again!'],
        ['Excellent Quality and Service', 'Excellent quality product with excellent customer service. The delivery was fast and the packaging was perfect. Very happy with this purchase!'],
        ['Highly Satisfied!', 'I am highly satisfied with this product. The quality is outstanding, the design is beautiful, and the value is excellent. Highly recommend to all!'],
        ['Best Purchase This Year!', 'This is definitely my best purchase this year! The product quality is exceptional, the design is elegant, and the service was excellent. Highly satisfied!']
    ];

    // Add reviews
    for ($i = 0; $i < count($fake_reviews); $i++) {
        $product_id = $product_ids[$i % count($product_ids)];
        $user_id = $user_ids[$i % count($user_ids)];
        $title = $conn->real_escape_string($fake_reviews[$i][0]);
        $comment = $conn->real_escape_string($fake_reviews[$i][1]);
        
        $insert_query = "INSERT INTO reviews (product_id, user_id, rating, title, comment, is_verified_purchase) 
                       VALUES ($product_id, $user_id, 5, '$title', '$comment', 1)";
        $conn->query($insert_query);
    }
}

// Redirect to home page
header('Location: index.php');
exit;
?>
