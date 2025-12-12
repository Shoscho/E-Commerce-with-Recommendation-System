<?php
/**
 * Batch conversion script to convert all admin pages from Bangla to English
 * This script will update all admin PHP files
 */

$admin_dir = __DIR__;
$files_to_convert = [
    'orders.php',
    'products.php',
    'users.php',
    'categories.php',
    'coupons.php',
    'support.php',
    'settings.php',
    'reports.php',
    'dashboard.php'
];

// Bangla to English translations
$translations = [
    // Admin Panel & Navigation
    'অ্যাডমিন প্যানেল' => 'Admin Panel',
    'ড্যাশবোর্ড' => 'Dashboard',
    'পণ্য ব্যবস্থাপনা' => 'Products Management',
    'অর্ডার' => 'Orders',
    'ব্যবহারকারী' => 'Users',
    'কুপন' => 'Coupons',
    'বিভাগ' => 'Categories',
    'সহায়তা' => 'Support',
    'সেটিংস' => 'Settings',
    'রিপোর্ট' => 'Reports',
    'লগআউট' => 'Logout',
    
    // Orders Page
    'অর্ডার ম্যানেজমেন্ট' => 'Orders Management',
    'অর্ডার সফলভাবে আপডেট হয়েছে।' => 'Order updated successfully.',
    'অর্ডার সফলভাবে মুছে ফেলা হয়েছে।' => 'Order deleted successfully.',
    'অর্ডার আইডি' => 'Order ID',
    'গ্রাহক' => 'Customer',
    'মোট পরিমাণ' => 'Total Amount',
    'পেমেন্ট স্ট্যাটাস' => 'Payment Status',
    'অর্ডার স্ট্যাটাস' => 'Order Status',
    'তারিখ' => 'Date',
    'অ্যাকশন' => 'Action',
    'সম্পাদনা' => 'Edit',
    'মুছুন' => 'Delete',
    'দেখুন' => 'View',
    
    // Products Page
    'পণ্য' => 'Products',
    'পণ্য সফলভাবে যোগ করা হয়েছে।' => 'Product added successfully.',
    'পণ্য সফলভাবে আপডেট হয়েছে।' => 'Product updated successfully.',
    'পণ্য সফলভাবে মুছে ফেলা হয়েছে।' => 'Product deleted successfully.',
    'পণ্যের নাম' => 'Product Name',
    'বিভাগ' => 'Category',
    'মূল্য' => 'Price',
    'ছাড়' => 'Discount',
    'স্টক' => 'Stock',
    'স্ট্যাটাস' => 'Status',
    'নতুন পণ্য যোগ করুন' => 'Add New Product',
    'পণ্য যোগ করুন' => 'Add Product',
    
    // Users Page
    'ব্যবহারকারী ম্যানেজমেন্ট' => 'Users Management',
    'ব্যবহারকারী সফলভাবে আপডেট হয়েছে।' => 'User updated successfully.',
    'ব্যবহারকারী সফলভাবে মুছে ফেলা হয়েছে।' => 'User deleted successfully.',
    'ব্যবহারকারীর নাম' => 'User Name',
    'ইমেল' => 'Email',
    'ফোন' => 'Phone',
    'যোগদানের তারিখ' => 'Joined Date',
    'অবস্থা' => 'Status',
    'সক্রিয়' => 'Active',
    'নিষ্ক্রিয়' => 'Inactive',
    'ব্লক করুন' => 'Block',
    'আনব্লক করুন' => 'Unblock',
    
    // Categories Page
    'বিভাগ ব্যবস্থাপনা' => 'Categories Management',
    'বিভাগ সফলভাবে যোগ করা হয়েছে।' => 'Category added successfully.',
    'বিভাগ সফলভাবে আপডেট হয়েছে।' => 'Category updated successfully.',
    'বিভাগ সফলভাবে মুছে ফেলা হয়েছে।' => 'Category deleted successfully.',
    'বিভাগের নাম' => 'Category Name',
    'বর্ণনা' => 'Description',
    'আইকন' => 'Icon',
    'নতুন বিভাগ যোগ করুন' => 'Add New Category',
    
    // Coupons Page
    'কুপন ব্যবস্থাপনা' => 'Coupons Management',
    'কুপন সফলভাবে যোগ করা হয়েছে।' => 'Coupon added successfully.',
    'কুপন সফলভাবে আপডেট হয়েছে।' => 'Coupon updated successfully.',
    'কুপন সফলভাবে মুছে ফেলা হয়েছে।' => 'Coupon deleted successfully.',
    'কুপন কোড' => 'Coupon Code',
    'ছাড় শতাংশ' => 'Discount Percentage',
    'মেয়াদ উত্তীর্ণ তারিখ' => 'Expiry Date',
    'নতুন কুপন যোগ করুন' => 'Add New Coupon',
    
    // Support Page
    'সহায়তা ব্যবস্থাপনা' => 'Support Management',
    'টিকিট' => 'Tickets',
    'টিকিট আইডি' => 'Ticket ID',
    'বিষয়' => 'Subject',
    'বার্তা' => 'Message',
    'অগ্রাধিকার' => 'Priority',
    'উচ্চ' => 'High',
    'মাঝারি' => 'Medium',
    'কম' => 'Low',
    'উত্তর দিন' => 'Reply',
    'বন্ধ করুন' => 'Close',
    
    // Settings Page
    'সেটিংস' => 'Settings',
    'সাইটের নাম' => 'Site Name',
    'সাইটের বর্ণনা' => 'Site Description',
    'লোগো URL' => 'Logo URL',
    'মুদ্রা' => 'Currency',
    'ট্যাক্স শতাংশ' => 'Tax Percentage',
    'ভ্যাট শতাংশ' => 'VAT Percentage',
    'সেটিংস সফলভাবে আপডেট হয়েছে।' => 'Settings updated successfully.',
    'সংরক্ষণ করুন' => 'Save',
    
    // Reports Page
    'রিপোর্ট' => 'Reports',
    'বিক্রয় রিপোর্ট' => 'Sales Report',
    'ব্যবহারকারী রিপোর্ট' => 'Users Report',
    'পণ্য রিপোর্ট' => 'Products Report',
    'মাসিক' => 'Monthly',
    'বার্ষিক' => 'Yearly',
    'সাপ্তাহিক' => 'Weekly',
    'মোট বিক্রয়' => 'Total Sales',
    'মোট ব্যবহারকারী' => 'Total Users',
    'মোট পণ্য' => 'Total Products',
    
    // Common
    'সফল' => 'Success',
    'ত্রুটি' => 'Error',
    'নিশ্চিত করুন' => 'Confirm',
    'বাতিল করুন' => 'Cancel',
    'পৃষ্ঠা' => 'Page',
    'প্রথম' => 'First',
    'শেষ' => 'Last',
    'পরবর্তী' => 'Next',
    'আগের' => 'Previous',
    'সার্চ' => 'Search',
    'ফিল্টার' => 'Filter',
    'রপ্তানি' => 'Export',
    'আমদানি' => 'Import',
    'ডাউনলোড' => 'Download',
    'আপলোড' => 'Upload',
    'হ্যাঁ' => 'Yes',
    'না' => 'No',
    'সম্পূর্ণ' => 'Completed',
    'অপেক্ষমান' => 'Pending',
    'বাতিল' => 'Cancelled',
    'lang="bn"' => 'lang="en"',
];

echo "<div style='padding: 30px; font-family: Arial; font-size: 16px;'>";
echo "<h2>Converting Admin Pages to English...</h2>";
echo "<p>Processing " . count($files_to_convert) . " files...</p>";
echo "<hr>";

$success_count = 0;
$error_count = 0;

foreach ($files_to_convert as $file) {
    $file_path = $admin_dir . '/' . $file;
    
    if (!file_exists($file_path)) {
        echo "<p style='color: orange;'>⚠️ File not found: $file</p>";
        $error_count++;
        continue;
    }
    
    // Read file
    $content = file_get_contents($file_path);
    $original_content = $content;
    
    // Replace all Bangla text with English
    foreach ($translations as $bangla => $english) {
        $content = str_replace($bangla, $english, $content);
    }
    
    // Write back to file
    if (file_put_contents($file_path, $content)) {
        echo "<p style='color: green;'>✅ $file - Converted successfully</p>";
        $success_count++;
    } else {
        echo "<p style='color: red;'>❌ $file - Failed to convert</p>";
        $error_count++;
    }
}

echo "<hr>";
echo "<h3 style='color: green;'>✅ Conversion Complete!</h3>";
echo "<p><strong>Successful:</strong> $success_count files</p>";
echo "<p><strong>Errors:</strong> $error_count files</p>";
echo "<p><a href='dashboard.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Go to Admin Dashboard</a></p>";
echo "</div>";
?>
