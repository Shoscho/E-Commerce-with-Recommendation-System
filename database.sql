-- Create Database
CREATE DATABASE IF NOT EXISTS ecommerce_bd;
USE ecommerce_bd;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    country VARCHAR(50),
    postal_code VARCHAR(20),
    profile_image VARCHAR(255),
    role ENUM('user', 'editor', 'super_admin') DEFAULT 'user',
    is_blocked BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) UNIQUE,
    description TEXT,
    icon VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    description LONGTEXT,
    price DECIMAL(10, 2) NOT NULL,
    discount_percentage DECIMAL(5, 2) DEFAULT 0,
    thumbnail VARCHAR(255),
    file_path VARCHAR(255),
    file_size INT,
    file_type VARCHAR(50),
    status ENUM('active', 'inactive', 'draft') DEFAULT 'draft',
    downloads_count INT DEFAULT 0,
    rating DECIMAL(3, 2) DEFAULT 0,
    total_reviews INT DEFAULT 0,
    is_featured BOOLEAN DEFAULT FALSE,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_slug (slug),
    FULLTEXT INDEX ft_search (name, description)
);

-- Product Screenshots Table
CREATE TABLE IF NOT EXISTS product_screenshots (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product (product_id)
);

-- Cart Table
CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    size VARCHAR(10),
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id),
    INDEX idx_user (user_id)
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    tax_amount DECIMAL(10, 2) DEFAULT 0,
    discount_amount DECIMAL(10, 2) DEFAULT 0,
    final_amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    coupon_code VARCHAR(50),
    customer_email VARCHAR(100),
    customer_phone VARCHAR(20),
    shipping_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (payment_status),
    INDEX idx_order_number (order_number)
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255),
    product_price DECIMAL(10, 2),
    quantity INT DEFAULT 1,
    size VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    INDEX idx_order (order_id)
);

-- Downloads Table
CREATE TABLE IF NOT EXISTS downloads (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    order_id INT NOT NULL,
    download_count INT DEFAULT 0,
    last_downloaded_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product_order (user_id, product_id, order_id),
    INDEX idx_user (user_id),
    INDEX idx_expires (expires_at)
);

-- Coupons Table
CREATE TABLE IF NOT EXISTS coupons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_type ENUM('flat', 'percentage') DEFAULT 'flat',
    discount_value DECIMAL(10, 2) NOT NULL,
    max_usage INT DEFAULT -1,
    current_usage INT DEFAULT 0,
    min_purchase_amount DECIMAL(10, 2) DEFAULT 0,
    valid_from TIMESTAMP,
    valid_until TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_code (code),
    INDEX idx_active (is_active)
);

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(255),
    comment TEXT,
    is_verified_purchase BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product_review (user_id, product_id),
    INDEX idx_product (product_id),
    INDEX idx_rating (rating)
);

-- Support Tickets Table
CREATE TABLE IF NOT EXISTS support_tickets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ticket_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('open', 'in_progress', 'resolved', 'closed') DEFAULT 'open',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    assigned_to INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_user (user_id)
);

-- Support Replies Table
CREATE TABLE IF NOT EXISTS support_replies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ticket_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES support_tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_ticket (ticket_id)
);

-- FAQ Table
CREATE TABLE IF NOT EXISTS faq (
    id INT PRIMARY KEY AUTO_INCREMENT,
    question VARCHAR(255) NOT NULL,
    answer LONGTEXT NOT NULL,
    category VARCHAR(100),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (is_active)
);

-- Settings Table
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value LONGTEXT,
    setting_type VARCHAR(50),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
);

-- Insert Default Categories
INSERT INTO categories (name, slug, description, icon) VALUES
('Website Templates', 'website-templates', 'Professional Website Templates', 'globe'),
('Mobile Apps', 'mobile-apps', 'Mobile Applications', 'smartphone'),
('Software', 'software', 'Desktop Software', 'package'),
('E-Books', 'ebooks', 'Digital Books and Guides', 'book'),
('Courses', 'courses', 'Online Courses and Tutorials', 'graduation-cap'),
('Plugins', 'plugins', 'WordPress and Other Plugins', 'puzzle');

-- Insert Default Settings
INSERT INTO settings (setting_key, setting_value, setting_type) VALUES
('site_name', 'Shoscho Fashion Hub', 'text'),
('site_description', 'The best fashion products marketplace in Bangladesh', 'text'),
('logo_url', '/images/logo.png', 'text'),
('currency', 'BDT', 'text'),
('tax_percentage', '0', 'number'),
('vat_percentage', '0', 'number'),
('email_from', 'noreply@shoscho.com', 'text'),
('bkash_enabled', '1', 'boolean'),
('nagad_enabled', '1', 'boolean'),
('download_expiry_days', '30', 'number'),
('max_download_count', '-1', 'number');

-- Create Admin User (password: Shoscho@123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@shoscho.com', '$2y$10$YIjlrPnoJ0HR.Ks1d3pCm.VVTXMnxZL.7p8X8nQvV8X8X8X8X8X8X', 'super_admin');

-- Create Sample Users for Reviews
INSERT INTO users (name, email, password, role) VALUES
('Sarah Johnson', 'sarah.johnson@email.com', '$2y$10$YIjlrPnoJ0HR.Ks1d3pCm.VVTXMnxZL.7p8X8nQvV8X8X8X8X8X8X', 'user'),
('Michael Chen', 'michael.chen@email.com', '$2y$10$YIjlrPnoJ0HR.Ks1d3pCm.VVTXMnxZL.7p8X8nQvV8X8X8X8X8X8X', 'user'),
('Emma Williams', 'emma.williams@email.com', '$2y$10$YIjlrPnoJ0HR.Ks1d3pCm.VVTXMnxZL.7p8X8nQvV8X8X8X8X8X8X', 'user'),
('David Brown', 'david.brown@email.com', '$2y$10$YIjlrPnoJ0HR.Ks1d3pCm.VVTXMnxZL.7p8X8nQvV8X8X8X8X8X8X', 'user'),
('Lisa Anderson', 'lisa.anderson@email.com', '$2y$10$YIjlrPnoJ0HR.Ks1d3pCm.VVTXMnxZL.7p8X8nQvV8X8X8X8X8X8X', 'user');

-- Insert Sample Reviews (5 star reviews)
INSERT INTO reviews (product_id, user_id, rating, title, comment, is_verified_purchase) VALUES
(1, 2, 5, 'Excellent Quality!', 'Amazing product! The quality is outstanding and it arrived quickly. Highly recommend to everyone!', TRUE),
(1, 3, 5, 'Perfect Purchase', 'Exactly what I was looking for. Great value for money and excellent customer service. Will buy again!', TRUE),
(1, 4, 4, 'Very Good', 'Good quality product with nice features. Delivery was fast and packaging was secure. Satisfied with my purchase.', TRUE),
(1, 5, 4, 'Great Product', 'Really happy with this purchase. The product works as described and looks even better in person.', TRUE),
(1, 6, 2, 'Disappointed', 'Product arrived damaged and the quality is not as advertised. Customer service was unhelpful. Not recommended.', TRUE);

-- Update existing tables to add missing columns (for existing databases)
ALTER TABLE cart ADD COLUMN IF NOT EXISTS size VARCHAR(10);
ALTER TABLE order_items ADD COLUMN IF NOT EXISTS size VARCHAR(10);
