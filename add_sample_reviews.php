<?php
require_once 'config.php';

if (!isAdmin()) {
    redirect('login.php');
}

$message = '';
$error = '';

// Add sample reviews
if (isset($_POST['add_reviews'])) {
    // First, check if we have users and products
    $users_query = "SELECT id FROM users WHERE role = 'user' LIMIT 5";
    $users_result = $conn->query($users_query);
    $users = [];
    while ($row = $users_result->fetch_assoc()) {
        $users[] = $row['id'];
    }

    $products_query = "SELECT id FROM products WHERE status = 'active' LIMIT 5";
    $products_result = $conn->query($products_query);
    $products = [];
    while ($row = $products_result->fetch_assoc()) {
        $products[] = $row['id'];
    }

    if (empty($users) || empty($products)) {
        $error = 'Please ensure there are at least 5 users and 5 products in the database.';
    } else {
        // Sample reviews data
        $reviews_data = [
            [
                'product_id' => $products[0],
                'user_id' => $users[0],
                'rating' => 5,
                'title' => 'Excellent Quality!',
                'comment' => 'Amazing product! The quality is outstanding and it arrived quickly. Highly recommend to everyone!',
                'is_verified_purchase' => 1
            ],
            [
                'product_id' => $products[0],
                'user_id' => $users[1],
                'rating' => 5,
                'title' => 'Perfect Purchase',
                'comment' => 'Exactly what I was looking for. Great value for money and excellent customer service. Will buy again!',
                'is_verified_purchase' => 1
            ],
            [
                'product_id' => $products[1],
                'user_id' => $users[2],
                'rating' => 4,
                'title' => 'Very Good',
                'comment' => 'Good quality product with nice features. Delivery was fast and packaging was secure. Satisfied with my purchase.',
                'is_verified_purchase' => 1
            ],
            [
                'product_id' => $products[2],
                'user_id' => $users[3],
                'rating' => 4,
                'title' => 'Great Product',
                'comment' => 'Really happy with this purchase. The product works as described and looks even better in person.',
                'is_verified_purchase' => 1
            ],
            [
                'product_id' => $products[3],
                'user_id' => $users[4],
                'rating' => 2,
                'title' => 'Disappointed',
                'comment' => 'Product arrived damaged and the quality is not as advertised. Customer service was unhelpful. Not recommended.',
                'is_verified_purchase' => 1
            ],
            [
                'product_id' => $products[4],
                'user_id' => $users[0],
                'rating' => 5,
                'title' => 'Outstanding!',
                'comment' => 'This is the best purchase I have made. Highly satisfied with the quality and service. Definitely buying more!',
                'is_verified_purchase' => 1
            ],
            [
                'product_id' => $products[1],
                'user_id' => $users[1],
                'rating' => 4,
                'title' => 'Recommended',
                'comment' => 'Good product at a reasonable price. Fast shipping and good packaging. Would recommend to friends.',
                'is_verified_purchase' => 1
            ],
            [
                'product_id' => $products[2],
                'user_id' => $users[2],
                'rating' => 5,
                'title' => 'Fantastic!',
                'comment' => 'Exceeded my expectations! The quality is premium and the customer service is excellent. Will definitely order again.',
                'is_verified_purchase' => 1
            ]
        ];

        $added = 0;
        $skipped = 0;

        foreach ($reviews_data as $review) {
            // Check if review already exists
            $check_query = "SELECT id FROM reviews WHERE product_id = {$review['product_id']} AND user_id = {$review['user_id']}";
            $check_result = $conn->query($check_query);

            if ($check_result->num_rows > 0) {
                $skipped++;
                continue;
            }

            $insert_query = "INSERT INTO reviews (product_id, user_id, rating, title, comment, is_verified_purchase) 
                           VALUES ({$review['product_id']}, {$review['user_id']}, {$review['rating']}, 
                                   '{$review['title']}', '{$review['comment']}', {$review['is_verified_purchase']})";

            if ($conn->query($insert_query)) {
                $added++;
            }
        }

        $message = "✅ Successfully added $added reviews! ($skipped reviews already existed)";
    }
}

// Get review statistics
$total_reviews = $conn->query("SELECT COUNT(*) as count FROM reviews")->fetch_assoc()['count'];
$reviews_by_rating = $conn->query("SELECT rating, COUNT(*) as count FROM reviews GROUP BY rating ORDER BY rating DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Sample Reviews - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-star"></i> Add Sample Customer Reviews</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <div class="alert alert-info mb-4">
                            <h5><i class="fas fa-info-circle"></i> About Sample Reviews</h5>
                            <p class="mb-0">
                                This tool will add 8 sample customer reviews with ratings from 2 to 5 stars to your database.
                                These reviews will be displayed on the home page in the "Customer Reviews" section.
                            </p>
                        </div>

                        <!-- Current Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-muted">Total Reviews</h5>
                                        <h2 class="text-primary"><?php echo $total_reviews; ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="text-muted mb-3">Reviews by Rating</h5>
                                        <?php foreach ($reviews_by_rating as $stat): ?>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>
                                                    <?php for ($i = 0; $i < $stat['rating']; $i++): ?>
                                                        <i class="fas fa-star text-warning"></i>
                                                    <?php endfor; ?>
                                                </span>
                                                <span class="badge bg-primary"><?php echo $stat['count']; ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form method="POST" class="mb-4">
                            <button type="submit" name="add_reviews" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-plus-circle"></i> Add Sample Reviews
                            </button>
                        </form>

                        <div class="alert alert-info">
                            <h6><i class="fas fa-lightbulb"></i> What will be added:</h6>
                            <ul class="mb-0">
                                <li>8 sample reviews with ratings from 2 to 5 stars</li>
                                <li>Reviews from different users about different products</li>
                                <li>Marked as verified purchases</li>
                                <li>Reviews will appear on the home page carousel</li>
                            </ul>
                        </div>

                        <div class="mt-4">
                            <a href="admin/dashboard.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                            <a href="index.php" class="btn btn-primary">
                                <i class="fas fa-home"></i> View Home Page
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
