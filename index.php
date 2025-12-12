<?php
require_once 'config.php';

// Get featured products
$featured_query = "SELECT * FROM products WHERE status = 'active' AND is_featured = TRUE LIMIT 6";
$featured_result = $conn->query($featured_query);
$featured_products = [];
while ($row = $featured_result->fetch_assoc()) {
    $featured_products[] = $row;
}

// Get all categories
$categories_query = "SELECT * FROM categories WHERE is_active = TRUE";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}

// Get all customer reviews
$reviews_query = "SELECT r.*, u.name FROM reviews r 
                  JOIN users u ON r.user_id = u.id 
                  ORDER BY r.created_at DESC";
$reviews_result = $conn->query($reviews_query);
$all_reviews = [];
while ($row = $reviews_result->fetch_assoc()) {
    $all_reviews[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoscho Fashion Hub - Best Fashion Products Platform</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-shopping-bag"></i> Shoscho Fashion Hub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <button class="nav-link btn btn-link" id="themeToggle" style="border: none; background: none; cursor: pointer; padding: 0.5rem 1rem;">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="faq.php">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <?php 
                        $cart_count = 0;
                        if (isLoggedIn()) {
                            $cart_query = "SELECT COUNT(*) as count FROM cart WHERE user_id = " . $_SESSION['user_id'];
                            $cart_result = $conn->query($cart_query);
                            if ($cart_result) {
                                $cart_row = $cart_result->fetch_assoc();
                                $cart_count = $cart_row['count'];
                            }
                        }
                        ?>
                        <a class="nav-link" href="<?php echo isLoggedIn() ? 'cart.php' : 'login.php'; ?>" style="position: relative;">
                            <i class="fas fa-shopping-cart"></i> Cart
                            <?php if ($cart_count > 0): ?>
                                <span class="badge bg-danger" style="position: absolute; top: -5px; right: -10px; font-size: 0.7rem;">
                                    <?php echo $cart_count; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                                <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <?php if (isAdmin()): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="admin/dashboard.php">Admin Panel</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white ms-2" href="signup.php">Sign Up</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Image Slider -->
    <section class="hero-section text-white py-5" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); min-height: 600px; position: relative; overflow: hidden;">
        <div class="container h-100">
            <div class="row align-items-center h-100">
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0" style="z-index: 2;">
                    <h1 class="display-3 fw-bold mb-3" style="font-size: 3.5rem; letter-spacing: -1px;">Redefine Your Style</h1>
                    <p class="lead mb-4" style="font-size: 1.2rem; line-height: 1.8; color: #e0e0e0;">Explore curated fashion collections crafted for trendsetters. Discover high-quality apparel, accessories, and lifestyle pieces — all in one place.</p>
                    <div class="d-flex gap-3 mb-4">
                        <a href="products.php" class="btn btn-lg" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); border: none; color: white; font-weight: 600; padding: 12px 40px; border-radius: 50px; transition: all 0.3s ease;">Shop Now</a>
                        <a href="#featured" class="btn btn-lg" style="border: 2px solid rgba(255,255,255,0.3); color: white; background: transparent; font-weight: 600; padding: 12px 40px; border-radius: 50px; transition: all 0.3s ease; backdrop-filter: blur(10px);">Explore Collections</a>
                    </div>
                    
                    <!-- Product Search Bar -->
                    <div style="max-width: 500px;">
                        <form method="GET" action="products.php" style="display: flex; gap: 10px; align-items: center;">
                            <input type="text" name="search" placeholder="Search for products..." style="flex: 1; padding: 12px 20px; border-radius: 50px; border: none; font-size: 1rem; background: rgba(255,255,255,0.95); color: #333;">
                            <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); border: none; color: white; font-weight: 600; padding: 12px 30px; border-radius: 50px; transition: all 0.3s ease; white-space: nowrap;">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12" style="position: relative; z-index: 1;">
                    <!-- Image Slider -->
                    <div class="image-slider" style="position: relative; width: 100%; height: 500px; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.4);">
                        <div class="slider-container" style="position: relative; width: 100%; height: 100%;">
                            <img src="assets/images/slider/fashion-1.jpg" alt="Fashion 1" class="slider-image" style="width: 100%; height: 100%; object-fit: cover; position: absolute; opacity: 1; transition: opacity 0.5s ease;">
                            <img src="assets/images/slider/fashion-2.jpg" alt="Fashion 2" class="slider-image" style="width: 100%; height: 100%; object-fit: cover; position: absolute; opacity: 0; transition: opacity 0.5s ease;">
                            <img src="assets/images/slider/fashion-3.jpg" alt="Fashion 3" class="slider-image" style="width: 100%; height: 100%; object-fit: cover; position: absolute; opacity: 0; transition: opacity 0.5s ease;">
                        </div>
                        
                        <!-- Slider Controls -->
                        <button class="slider-btn slider-prev" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.3); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; font-size: 24px; cursor: pointer; z-index: 10; transition: all 0.3s ease; backdrop-filter: blur(10px);">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="slider-next" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.3); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; font-size: 24px; cursor: pointer; z-index: 10; transition: all 0.3s ease; backdrop-filter: blur(10px);">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                        
                        <!-- Slider Indicators -->
                        <div style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); display: flex; gap: 10px; z-index: 10;">
                            <span class="slider-dot active" style="width: 12px; height: 12px; border-radius: 50%; background: white; cursor: pointer; transition: all 0.3s ease;"></span>
                            <span class="slider-dot" style="width: 12px; height: 12px; border-radius: 50%; background: rgba(255,255,255,0.5); cursor: pointer; transition: all 0.3s ease;"></span>
                            <span class="slider-dot" style="width: 12px; height: 12px; border-radius: 50%; background: rgba(255,255,255,0.5); cursor: pointer; transition: all 0.3s ease;"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section - Modern Fashion Design -->
    <section class="categories-section py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #f0f2f5 100%);">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="mb-3" style="font-size: 2.5rem; font-weight: 700; color: #1a1a2e;">Explore Collections</h2>
                <p style="color: #666; font-size: 1.1rem;">Discover our curated fashion categories</p>
            </div>
            <div class="row g-4">
                <!-- Fashion Categories -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a href="products.php?category=apparel" class="category-card text-decoration-none" style="display: block; background: white; border-radius: 16px; padding: 40px 30px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="category-icon mb-4">
                            <i class="fas fa-tshirt" style="font-size: 3.5rem; color: #ff6b6b;"></i>
                        </div>
                        <h5 style="font-size: 1.3rem; font-weight: 600; color: #1a1a2e; margin-bottom: 10px;">Apparel</h5>
                        <p style="color: #999; font-size: 0.95rem; margin: 0;">Premium clothing & fashion wear</p>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a href="products.php?category=accessories" class="category-card text-decoration-none" style="display: block; background: white; border-radius: 16px; padding: 40px 30px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="category-icon mb-4">
                            <i class="fas fa-ring" style="font-size: 3.5rem; color: #ffd700;"></i>
                        </div>
                        <h5 style="font-size: 1.3rem; font-weight: 600; color: #1a1a2e; margin-bottom: 10px;">Accessories</h5>
                        <p style="color: #999; font-size: 0.95rem; margin: 0;">Jewelry, bags & stylish accessories</p>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a href="products.php?category=footwear" class="category-card text-decoration-none" style="display: block; background: white; border-radius: 16px; padding: 40px 30px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="category-icon mb-4">
                            <i class="fas fa-shoe-prints" style="font-size: 3.5rem; color: #333;"></i>
                        </div>
                        <h5 style="font-size: 1.3rem; font-weight: 600; color: #1a1a2e; margin-bottom: 10px;">Footwear</h5>
                        <p style="color: #999; font-size: 0.95rem; margin: 0;">Shoes, sneakers & casual wear</p>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a href="products.php?category=eyewear" class="category-card text-decoration-none" style="display: block; background: white; border-radius: 16px; padding: 40px 30px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="category-icon mb-4">
                            <i class="fas fa-glasses" style="font-size: 3.5rem; color: #ff6b6b;"></i>
                        </div>
                        <h5 style="font-size: 1.3rem; font-weight: 600; color: #1a1a2e; margin-bottom: 10px;">Eyewear</h5>
                        <p style="color: #999; font-size: 0.95rem; margin: 0;">Sunglasses & optical frames</p>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a href="products.php?category=watches" class="category-card text-decoration-none" style="display: block; background: white; border-radius: 16px; padding: 40px 30px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="category-icon mb-4">
                            <i class="fas fa-watch" style="font-size: 3.5rem; color: #ffd700;"></i>
                        </div>
                        <h5 style="font-size: 1.3rem; font-weight: 600; color: #1a1a2e; margin-bottom: 10px;">Watches</h5>
                        <p style="color: #999; font-size: 0.95rem; margin: 0;">Luxury & casual timepieces</p>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a href="products.php?category=lifestyle" class="category-card text-decoration-none" style="display: block; background: white; border-radius: 16px; padding: 40px 30px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="category-icon mb-4">
                            <i class="fas fa-heart" style="font-size: 3.5rem; color: #ff6b6b;"></i>
                        </div>
                        <h5 style="font-size: 1.3rem; font-weight: 600; color: #1a1a2e; margin-bottom: 10px;">Lifestyle</h5>
                        <p style="color: #999; font-size: 0.95rem; margin: 0;">Home & lifestyle products</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <style>
        .category-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15) !important;
        }
        
        .slider-prev:hover, .slider-next:hover {
            background: rgba(255,255,255,0.5) !important;
            transform: translateY(-50%) scale(1.1);
        }
    </style>

    <!-- Featured Products Section -->
    <section id="featured" class="featured-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">Featured Products</h2>
            <div class="row g-4">
                <?php foreach ($featured_products as $product): 
                    $discounted_price = $product['price'] - ($product['price'] * $product['discount_percentage'] / 100);
                ?>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="product-card h-100">
                            <div class="product-image position-relative">
                                <img src="<?php echo htmlspecialchars($product['thumbnail']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid">
                                <?php if ($product['discount_percentage'] > 0): ?>
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                        -<?php echo intval($product['discount_percentage']); ?>%
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="product-body p-4">
                                <h5 class="product-title mb-2"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="product-description text-muted small mb-3"><?php echo substr(htmlspecialchars($product['description']), 0, 100) . '...'; ?></p>
                                <div class="product-rating mb-3">
                                    <div class="stars">
                                        <?php 
                                        $rating = intval($product['rating']);
                                        for ($i = 0; $i < 5; $i++):
                                            if ($i < $rating):
                                                echo '<i class="fas fa-star text-warning"></i>';
                                            else:
                                                echo '<i class="far fa-star text-warning"></i>';
                                            endif;
                                        endfor;
                                        ?>
                                    </div>
                                    <small class="text-muted">(<?php echo $product['total_reviews']; ?> reviews)</small>
                                </div>
                                <div class="product-price mb-3">
                                    <?php if ($product['discount_percentage'] > 0): ?>
                                        <span class="original-price text-muted text-decoration-line-through">
                                            <?php echo formatPrice($product['price']); ?>
                                        </span>
                                        <span class="discounted-price h5 text-primary">
                                            <?php echo formatPrice($discounted_price); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="h5 text-primary"><?php echo formatPrice($product['price']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-grid gap-2">
                                    <?php if (isLoggedIn()): ?>
                                        <form method="POST" action="product-detail.php?id=<?php echo $product['id']; ?>" style="display: none;" id="addToCartForm<?php echo $product['id']; ?>">
                                            <input type="hidden" name="add_to_cart" value="1">
                                            <input type="hidden" name="quantity" value="1">
                                        </form>
                                        <button type="button" class="btn btn-success mb-2" onclick="document.getElementById('addToCartForm<?php echo $product['id']; ?>').submit();">
                                            <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </button>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-success mb-2">
                                            <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </a>
                                    <?php endif; ?>
                                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Customer Reviews Section with Carousel -->
    <section class="reviews-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="mb-3">Customer Reviews</h2>
                <p class="text-muted">See what our customers say about our products</p>
            </div>
            
            <?php if (!empty($all_reviews)): ?>
                <div class="position-relative">
                    <!-- Reviews Carousel Container -->
                    <div class="reviews-carousel-container" style="position: relative; overflow: hidden;">
                        <div class="reviews-carousel" id="reviewsCarousel" style="display: flex; transition: transform 0.5s ease; gap: 20px;">
                            <?php foreach ($all_reviews as $review): ?>
                                <div class="review-card-wrapper" style="flex: 0 0 calc(33.333% - 14px); min-width: 300px;">
                                    <div class="review-card p-4 h-100" style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-left: 4px solid <?php echo $review['rating'] >= 4 ? '#28a745' : ($review['rating'] >= 3 ? '#ffc107' : '#dc3545'); ?>;">
                                        <!-- Star Rating -->
                                        <div class="stars mb-3">
                                            <?php 
                                            for ($i = 0; $i < 5; $i++):
                                                if ($i < $review['rating']):
                                                    echo '<i class="fas fa-star text-warning"></i>';
                                                else:
                                                    echo '<i class="far fa-star text-warning"></i>';
                                                endif;
                                            endfor;
                                            ?>
                                        </div>
                                        
                                        <!-- Review Title -->
                                        <h6 class="mb-2 fw-bold"><?php echo htmlspecialchars($review['title']); ?></h6>
                                        
                                        <!-- Review Comment -->
                                        <p class="mb-3 text-muted" style="font-size: 0.95rem; line-height: 1.6;"><?php echo htmlspecialchars($review['comment']); ?></p>
                                        
                                        <!-- Reviewer Info -->
                                        <div style="border-top: 1px solid #eee; padding-top: 12px;">
                                            <h6 class="mb-0" style="font-size: 0.95rem;"><?php echo htmlspecialchars($review['name']); ?></h6>
                                            <small class="text-muted">
                                                <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                                <?php if ($review['is_verified_purchase']): ?>
                                                    <span class="badge bg-success ms-2" style="font-size: 0.7rem;">Verified</span>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Navigation Buttons -->
                    <button class="review-nav-btn review-prev" id="reviewPrev" style="position: absolute; left: -60px; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; font-size: 20px; cursor: pointer; z-index: 10; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(255,107,107,0.3);">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="review-nav-btn review-next" id="reviewNext" style="position: absolute; right: -60px; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; font-size: 20px; cursor: pointer; z-index: 10; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(255,107,107,0.3);">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                
                <!-- Review Counter -->
                <div class="text-center mt-4">
                    <small class="text-muted">
                        Showing <span id="reviewCount">1</span> of <span id="reviewTotal"><?php echo count($all_reviews); ?></span> reviews
                    </small>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <p class="mb-0">No customer reviews yet. Be the first to review!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-3 col-md-6">
                    <h5 class="mb-3">Shoscho Fashion Hub</h5>
                    <p>The most trusted fashion products marketplace in Bangladesh.</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="products.php" class="text-white-50 text-decoration-none">Products</a></li>
                        <li><a href="faq.php" class="text-white-50 text-decoration-none">FAQ</a></li>
                        <li><a href="contact.php" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="mb-3">Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Terms & Conditions</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Return Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="mb-3">Contact Us</h5>
                    <p>
                        <i class="fas fa-envelope"></i> shoscho171@gmail.com<br>
                        <i class="fas fa-phone"></i> +880 1739221786<br>
                        <i class="fas fa-map-marker-alt"></i> Dhaka, Bangladesh
                    </p>
                </div>
            </div>
            <hr class="bg-white-50">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 Shoscho Fashion Hub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    
    <!-- Image Slider Script -->
    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slider-image');
        const dots = document.querySelectorAll('.slider-dot');
        const totalSlides = slides.length;

        function showSlide(n) {
            slides.forEach(slide => slide.style.opacity = '0');
            dots.forEach(dot => dot.classList.remove('active'));
            
            slides[n].style.opacity = '1';
            dots[n].classList.add('active');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(currentSlide);
        }

        // Auto-slide every 5 seconds
        setInterval(nextSlide, 5000);

        // Button controls
        document.querySelector('.slider-prev').addEventListener('click', prevSlide);
        document.querySelector('.slider-next').addEventListener('click', nextSlide);

        // Dot controls
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });

        // Hover effects for buttons
        const buttons = document.querySelectorAll('.slider-prev, .slider-next');
        buttons.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.background = 'rgba(255,255,255,0.5)';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.background = 'rgba(255,255,255,0.3)';
            });
        });

        // Theme Toggle Handler
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;

        // Initialize theme on page load
        function initializeTheme() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            console.log('Initializing theme:', savedTheme);
            html.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        }

        // Update theme icon
        function updateThemeIcon(theme) {
            if (!themeToggle) return;
            const icon = themeToggle.querySelector('i');
            if (!icon) return;
            
            if (theme === 'dark') {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            }
        }

        // Toggle theme
        if (themeToggle) {
            themeToggle.addEventListener('click', function(e) {
                e.preventDefault();
                const currentTheme = html.getAttribute('data-theme') || 'light';
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                console.log('Switching theme from', currentTheme, 'to', newTheme);
                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeIcon(newTheme);
            });
        }

        // Initialize theme on page load
        initializeTheme();

        // Reviews Carousel Functionality
        const carousel = document.getElementById('reviewsCarousel');
        const prevBtn = document.getElementById('reviewPrev');
        const nextBtn = document.getElementById('reviewNext');
        const reviewCount = document.getElementById('reviewCount');
        const reviewTotal = document.getElementById('reviewTotal');
        
        if (carousel) {
            let currentPosition = 0;
            const cardWidth = 360; // 300px + 20px gap + padding
            const totalCards = carousel.querySelectorAll('.review-card-wrapper').length;
            const visibleCards = 3;
            const maxScroll = Math.max(0, totalCards - visibleCards);

            function updateCarousel() {
                const translateX = -currentPosition * cardWidth;
                carousel.style.transform = `translateX(${translateX}px)`;
                
                // Update review counter
                const visibleCount = Math.min(visibleCards, totalCards - currentPosition);
                reviewCount.textContent = Math.min(currentPosition + 1, totalCards);
                
                // Disable buttons at boundaries
                prevBtn.style.opacity = currentPosition === 0 ? '0.5' : '1';
                prevBtn.style.cursor = currentPosition === 0 ? 'not-allowed' : 'pointer';
                nextBtn.style.opacity = currentPosition >= maxScroll ? '0.5' : '1';
                nextBtn.style.cursor = currentPosition >= maxScroll ? 'not-allowed' : 'pointer';
            }

            prevBtn.addEventListener('click', () => {
                if (currentPosition > 0) {
                    currentPosition--;
                    updateCarousel();
                }
            });

            nextBtn.addEventListener('click', () => {
                if (currentPosition < maxScroll) {
                    currentPosition++;
                    updateCarousel();
                }
            });

            // Hover effects
            prevBtn.addEventListener('mouseenter', function() {
                if (currentPosition > 0) {
                    this.style.transform = 'translateY(-50%) scale(1.1)';
                }
            });
            prevBtn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(-50%)';
            });

            nextBtn.addEventListener('mouseenter', function() {
                if (currentPosition < maxScroll) {
                    this.style.transform = 'translateY(-50%) scale(1.1)';
                }
            });
            nextBtn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(-50%)';
            });

            // Initialize
            updateCarousel();
        }
    </script>
</body>
</html>
