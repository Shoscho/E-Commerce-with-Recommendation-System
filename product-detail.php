<?php
require_once 'config.php';

$product_id = intval($_GET['id'] ?? 0);

if ($product_id === 0) {
    redirect('products.php');
}

// Get product
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.id = $product_id AND p.status = 'active'";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    redirect('products.php');
}

$product = $result->fetch_assoc();

// Get screenshots
$screenshots_query = "SELECT * FROM product_screenshots WHERE product_id = $product_id ORDER BY display_order";
$screenshots_result = $conn->query($screenshots_query);
$screenshots = [];
while ($row = $screenshots_result->fetch_assoc()) {
    $screenshots[] = $row;
}

// Get related products
$related_query = "SELECT * FROM products WHERE category_id = {$product['category_id']} AND id != $product_id AND status = 'active' LIMIT 4";
$related_result = $conn->query($related_query);
$related_products = [];
while ($row = $related_result->fetch_assoc()) {
    $related_products[] = $row;
}

// Get reviews
$reviews_query = "SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = $product_id ORDER BY r.created_at DESC LIMIT 5";
$reviews_result = $conn->query($reviews_query);
$reviews = [];
while ($row = $reviews_result->fetch_assoc()) {
    $reviews[] = $row;
}

$discounted_price = $product['price'] - ($product['price'] * $product['discount_percentage'] / 100);

// Determine if size is required based on category and what type of sizes
$apparel_categories = ['apparel', 'clothing', 'fashion'];
$shoe_categories = ['footwear', 'shoes'];
$watch_categories = ['watches'];

$category_name_lower = strtolower($product['category_name'] ?? '');

$size_required = false;
$size_type = 'none'; // 'apparel', 'shoes', 'watches', 'none'

if (in_array($category_name_lower, $apparel_categories)) {
    $size_required = true;
    $size_type = 'apparel';
} elseif (in_array($category_name_lower, $shoe_categories)) {
    $size_required = true;
    $size_type = 'shoes';
} elseif (in_array($category_name_lower, $watch_categories)) {
    $size_required = true;
    $size_type = 'watches';
}

// Handle add to cart
$add_to_cart_success = false;
$cart_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        redirect('login.php');
    }

    $user_id = $_SESSION['user_id'];
    $quantity = intval($_POST['quantity'] ?? 1);
    $size = sanitize($_POST['size'] ?? '');

    if ($size_required && empty($size)) {
        // Size is required for this category - redirect back with error
        redirect('product-detail.php?id=' . $product_id . '&error=size_required');
    }

    // Check if cart table has size column
    $cartColumns = $conn->query("SHOW COLUMNS FROM cart");
    $hasSize = false;
    while ($column = $cartColumns->fetch_assoc()) {
        if ($column['Field'] === 'size') {
            $hasSize = true;
            break;
        }
    }

    if (!$hasSize) {
        // Add size column if it doesn't exist
        $conn->query("ALTER TABLE cart ADD COLUMN size VARCHAR(10) AFTER quantity");
    }

    // Check if already in cart with same size
    $check_query = "SELECT id FROM cart WHERE user_id = $user_id AND product_id = $product_id AND size = '$size'";
    $check_result = $conn->query($check_query);

    if ($check_result && $check_result->num_rows > 0) {
        $update_query = "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id AND size = '$size'";
        $conn->query($update_query);
    } else {
        $insert_query = "INSERT INTO cart (user_id, product_id, quantity, size) VALUES ($user_id, $product_id, $quantity, '$size')";
        $conn->query($insert_query);
    }

    $add_to_cart_success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Shoscho Fashion Hub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="products.php">Products</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">
                                <i class="fas fa-shopping-cart"></i> Cart
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <?php if ($add_to_cart_success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
                <i class="fas fa-check-circle"></i> Product added to cart successfully! Redirecting to cart in 2 seconds... <a href="cart.php">Click here if not redirected</a>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <script>
                setTimeout(function() {
                    window.location.href = 'cart.php';
                }, 2000);
            </script>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'size_required'): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> Please select a size before adding to cart
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="product-image-container">
                    <img src="<?php echo htmlspecialchars($product['thumbnail']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid mb-3" id="mainImage">
                    
                    <?php if (!empty($screenshots)): ?>
                        <div class="row g-2">
                            <div class="col-12">
                                <h6>Screenshots</h6>
                            </div>
                            <?php foreach ($screenshots as $screenshot): ?>
                                <div class="col-3">
                                    <img src="<?php echo htmlspecialchars($screenshot['image_path']); ?>" alt="Screenshot" class="img-fluid cursor-pointer" onclick="document.getElementById('mainImage').src = this.src">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6 col-md-12">
                <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="mb-3">
                    <span class="badge bg-primary"><?php echo htmlspecialchars($product['category_name']); ?></span>
                </div>

                <!-- Rating -->
                <div class="mb-3">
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
                    <small class="text-muted"><?php echo $product['total_reviews']; ?> Reviews</small>
                </div>

                <!-- Price -->
                <div class="mb-4">
                    <h3 class="text-primary">
                        <?php if ($product['discount_percentage'] > 0): ?>
                            <span class="text-muted text-decoration-line-through"><?php echo formatPrice($product['price']); ?></span>
                            <?php echo formatPrice($discounted_price); ?>
                            <span class="badge bg-danger ms-2">-<?php echo intval($product['discount_percentage']); ?>%</span>
                        <?php else: ?>
                            <?php echo formatPrice($product['price']); ?>
                        <?php endif; ?>
                    </h3>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <h5>Description</h5>
                    <p><?php echo nl2br(htmlspecialchars($product['description'] ?? 'No description available')); ?></p>
                </div>

                <!-- File Info -->
                <div class="mb-4">
                    <h5>File Information</h5>
                    <ul class="list-unstyled">
                        <li><strong>File Type:</strong> <?php echo htmlspecialchars($product['file_type'] ?? 'N/A'); ?></li>
                        <li><strong>File Size:</strong> <?php echo round(($product['file_size'] ?? 0) / 1024 / 1024, 2); ?> MB</li>
                        <li><strong>Downloads:</strong> <?php echo $product['downloads_count'] ?? 0; ?> times</li>
                    </ul>
                </div>

                <!-- Add to Cart -->
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" class="mb-4">
                    <div class="row g-3 align-items-end">
                        <?php if ($size_required): ?>
                            <div class="col-md-4">
                                <label for="size" class="form-label">
                                    <?php 
                                    if ($size_type === 'apparel') {
                                        echo 'Size *';
                                    } elseif ($size_type === 'shoes') {
                                        echo 'Shoe Size *';
                                    } elseif ($size_type === 'watches') {
                                        echo 'Band Size *';
                                    }
                                    ?>
                                </label>
                                <select class="form-select" id="size" name="size" required>
                                    <option value="">Select Size</option>
                                    
                                    <?php if ($size_type === 'apparel'): ?>
                                        <option value="XS">Extra Small (XS)</option>
                                        <option value="S">Small (S)</option>
                                        <option value="M">Medium (M)</option>
                                        <option value="L">Large (L)</option>
                                        <option value="XL">Extra Large (XL)</option>
                                        <option value="XXL">2X Large (XXL)</option>
                                    <?php elseif ($size_type === 'shoes'): ?>
                                        <option value="36">36</option>
                                        <option value="37">37</option>
                                        <option value="38">38</option>
                                        <option value="39">39</option>
                                        <option value="40">40</option>
                                        <option value="41">41</option>
                                        <option value="42">42</option>
                                        <option value="43">43</option>
                                        <option value="44">44</option>
                                        <option value="45">45</option>
                                        <option value="46">46</option>
                                        <option value="47">47</option>
                                    <?php elseif ($size_type === 'watches'): ?>
                                        <option value="Small">Small</option>
                                        <option value="Medium">Medium</option>
                                        <option value="Large">Large</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1">
                            </div>
                        <?php else: ?>
                            <div class="col-md-8">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1">
                            </div>
                        <?php endif; ?>
                        <div class="col-md-<?php echo $size_required ? '4' : '4'; ?>">
                            <?php if (isLoggedIn()): ?>
                                <button type="submit" name="add_to_cart" value="1" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>

                <!-- Buy Now -->
                <form method="POST" action="checkout.php" class="mb-4">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="quantity" value="1">
                    <?php if (isLoggedIn()): ?>
                        <button type="submit" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-credit-card"></i> Buy Now
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="row mt-5">
            <div class="col-lg-8">
                <h3 class="mb-4">Customer Reviews</h3>
                
                <?php if (empty($reviews)): ?>
                    <p class="text-muted">No reviews yet.</p>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="card-title"><?php echo htmlspecialchars($review['title']); ?></h6>
                                        <p class="text-muted small mb-2">
                                            <?php echo htmlspecialchars($review['name']); ?> - 
                                            <?php echo date('d M Y', strtotime($review['created_at'])); ?>
                                        </p>
                                    </div>
                                    <div class="stars">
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
                                </div>
                                <p class="card-text"><?php echo htmlspecialchars($review['comment']); ?></p>
                                <?php if ($review['is_verified_purchase']): ?>
                                    <span class="badge bg-success">Verified Purchase</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
            <div class="row mt-5">
                <div class="col-12">
                    <h3 class="mb-4">Related Products</h3>
                </div>
                <?php foreach ($related_products as $related): 
                    $rel_discounted = $related['price'] - ($related['price'] * $related['discount_percentage'] / 100);
                ?>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="product-card h-100">
                            <div class="product-image position-relative">
                                <img src="<?php echo htmlspecialchars($related['thumbnail']); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>" class="img-fluid">
                            </div>
                            <div class="product-body p-4">
                                <h5 class="product-title mb-2"><?php echo htmlspecialchars($related['name']); ?></h5>
                                <div class="product-price mb-3">
                                    <span class="h5 text-primary"><?php echo formatPrice($rel_discounted); ?></span>
                                </div>
                                <a href="product-detail.php?id=<?php echo $related['id']; ?>" class="btn btn-primary w-100">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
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

        // Add to Cart Form Validation
        const addToCartForm = document.querySelector('form[method="POST"]');
        const sizeSelect = document.getElementById('size');
        
        if (addToCartForm && sizeSelect) {
            // Only validate size if the field exists (size is required for this product)
            addToCartForm.addEventListener('submit', function(e) {
                if (!sizeSelect.value || sizeSelect.value === '') {
                    e.preventDefault();
                    alert('Please select a size before adding to cart');
                    sizeSelect.focus();
                    sizeSelect.classList.add('is-invalid');
                    return false;
                }
            });

            // Remove invalid class when user selects a size
            sizeSelect.addEventListener('change', function() {
                if (this.value !== '') {
                    this.classList.remove('is-invalid');
                }
            });
        }
    </script>
</body>
</html>
