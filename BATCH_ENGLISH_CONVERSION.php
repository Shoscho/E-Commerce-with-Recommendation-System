<?php
/**
 * Batch English Conversion Script
 * This script helps identify all Bengali text in the project
 */

// Bengali to English translations
$translations = [
    // Navigation
    'হোম' => 'Home',
    'পণ্য' => 'Products',
    'প্রশ্নোত্তর' => 'FAQ',
    'যোগাযোগ' => 'Contact',
    'কার্ট' => 'Cart',
    'ড্যাশবোর্ড' => 'Dashboard',
    'আমার অর্ডার' => 'My Orders',
    'প্রোফাইল' => 'Profile',
    'অ্যাডমিন প্যানেল' => 'Admin Panel',
    'লগআউট' => 'Logout',
    'লগইন' => 'Login',
    'সাইন আপ' => 'Sign Up',
    
    // Forms
    'ইমেইল' => 'Email',
    'পাসওয়ার্ড' => 'Password',
    'নাম' => 'Name',
    'ফোন' => 'Phone',
    'ঠিকানা' => 'Address',
    'শহর' => 'City',
    'দেশ' => 'Country',
    'পোস্টাল কোড' => 'Postal Code',
    
    // Actions
    'বিস্তারিত দেখুন' => 'View Details',
    'কিনুন' => 'Buy Now',
    'কার্টে যোগ করুন' => 'Add to Cart',
    'সংরক্ষণ করুন' => 'Save',
    'আপডেট করুন' => 'Update',
    'মুছুন' => 'Delete',
    'সম্পাদনা করুন' => 'Edit',
    'পাঠান' => 'Send',
    
    // Status
    'সফল' => 'Success',
    'ব্যর্থ' => 'Failed',
    'অপেক্ষমাণ' => 'Pending',
    'সম্পন্ন' => 'Completed',
    
    // Messages
    'সফলভাবে' => 'Successfully',
    'ত্রুটি' => 'Error',
    'সতর্কতা' => 'Warning',
    'তথ্য' => 'Info',
    
    // Common
    'বিভাগ' => 'Category',
    'অনুসন্ধান' => 'Search',
    'ফিল্টার' => 'Filter',
    'সাজান' => 'Sort',
    'পরবর্তী' => 'Next',
    'পূর্ববর্তী' => 'Previous',
    'ফিরে যান' => 'Back',
    'দেখুন' => 'View',
];

echo "Bengali to English Translations:\n";
echo "================================\n\n";

foreach ($translations as $bengali => $english) {
    echo "Find:    " . $bengali . "\n";
    echo "Replace: " . $english . "\n";
    echo "---\n";
}

echo "\n\nWebsite Name:\n";
echo "Find:    Digital Bazaar\n";
echo "Replace: Shoscho Fashion Hub\n";
?>
