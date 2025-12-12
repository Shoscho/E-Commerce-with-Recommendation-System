<?php
require_once 'config.php';

// Get filters
$category = sanitize($_GET['category'] ?? '');
$search = sanitize($_GET['search'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'newest');
$page = intval($_GET['page'] ?? 1);
$per_page = 12;

// Build query
$where_conditions = ["p.status = 'active'"];

if (!empty($category)) {
    $where_conditions[] = "c.slug = '$category'";
}

if (!empty($search)) {
    // Use LIKE for better compatibility instead of MATCH/AGAINST
    $search_escaped = $conn->real_escape_string($search);
    $where_conditions[] = "(p.name LIKE '%$search_escaped%' OR p.description LIKE '%$search_escaped%' OR c.name LIKE '%$search_escaped%')";
}

$where_clause = implode(' AND ', $where_conditions);

// Get total count
$count_query = "SELECT COUNT(*) as total FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $where_clause";
$count_result = $conn->query($count_query);
$total_products = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_products / $per_page);
$offset = ($page - 1) * $per_page;

// Get products
$order_by = match($sort) {
    'price_low' => 'p.price ASC',
    'price_high' => 'p.price DESC',
    'popular' => 'p.downloads_count DESC',
    'rating' => 'p.rating DESC',
    default => 'p.created_at DESC'
};

$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE $where_clause 
          ORDER BY $order_by 
          LIMIT $per_page OFFSET $offset";

$result = $conn->query($query);
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

// Get categories for filter
$categories_query = "SELECT * FROM categories WHERE is_active = TRUE";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Shoscho Fashion Hub</title>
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

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Filters</h5>
                    </div>
                    <div class="card-body">
                        <!-- Search -->
                        <form method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>" autocomplete="off">
                                <button class="btn btn-primary" type="submit" title="Search products">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <?php if (!empty($category)): ?>
                                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                            <?php endif; ?>
                            <?php if (!empty($sort) && $sort !== 'newest'): ?>
                                <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                            <?php endif; ?>
                        </form>

                        <!-- Category Filter -->
                        <div class="mb-4">
                            <h6 class="mb-3">Categories</h6>
                            <div class="list-group list-group-flush">
                                <a href="products.php" class="list-group-item list-group-item-action <?php echo empty($category) ? 'active' : ''; ?>">
                                    All Products
                                </a>
                                <?php foreach ($categories as $cat): ?>
                                    <a href="products.php?category=<?php echo urlencode($cat['slug']); ?>" 
                                       class="list-group-item list-group-item-action <?php echo $category === $cat['slug'] ? 'active' : ''; ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Sort -->
                        <div class="mb-4">
                            <h6 class="mb-3">Sort By</h6>
                            <select class="form-select" id="sortSelect" onchange="updateSort(this.value)">
                                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                                <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                                <option value="rating" <?php echo $sort === 'rating' ? 'selected' : ''; ?>>Top Rated</option>
                            </select>
                        </div>
                        
                        <script>
                        function updateSort(sortValue) {
                            let url = 'products.php?sort=' + sortValue;
                            <?php if (!empty($category)): ?>
                                url += '&category=<?php echo urlencode($category); ?>';
                            <?php endif; ?>
                            <?php if (!empty($search)): ?>
                                url += '&search=<?php echo urlencode($search); ?>';
                            <?php endif; ?>
                            window.location.href = url;
                        }
                        </script>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9 col-md-8">
                <div class="mb-4">
                    <h3>Products (Total: <?php echo $total_products; ?>)</h3>
                </div>

                <?php if (empty($products)): ?>
                    <div class="alert alert-info">
                        No products found. Try different filters.
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($products as $product): 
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
                                        <p class="product-category text-muted small mb-2">
                                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                                        </p>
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
                                            <small class="text-muted">(<?php echo $product['total_reviews']; ?>)</small>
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
                                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary w-100">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation" class="mt-5">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="products.php?page=1<?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>&sort=<?php echo $sort; ?>">First</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="products.php?page=<?php echo $page - 1; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>&sort=<?php echo $sort; ?>">Previous</a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="products.php?page=<?php echo $i; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>&sort=<?php echo $sort; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="products.php?page=<?php echo $page + 1; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>&sort=<?php echo $sort; ?>">Next</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="products.php?page=<?php echo $total_pages; ?><?php echo !empty($category) ? '&category=' . urlencode($category) : ''; ?>&sort=<?php echo $sort; ?>">Last</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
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
    </script>
</body>
</html>
