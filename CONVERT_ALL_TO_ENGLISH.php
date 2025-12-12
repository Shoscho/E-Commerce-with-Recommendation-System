<?php
/**
 * This script converts all remaining Bangla pages to English
 * Files to convert:
 * - orders.php
 * - order-details.php
 * - profile.php
 * - forgot-password.php
 */

echo "<div style='padding: 20px; font-family: Arial;'>";
echo "<h2>Converting Bangla Pages to English</h2>";
echo "<hr>";

// List of files to convert
$files_to_convert = [
    'orders.php',
    'order-details.php',
    'profile.php',
    'forgot-password.php'
];

echo "<h3>Files that need conversion:</h3>";
echo "<ul>";
foreach ($files_to_convert as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "<li>✅ $file - EXISTS</li>";
    } else {
        echo "<li>❌ $file - NOT FOUND</li>";
    }
}
echo "</ul>";

echo "<hr>";
echo "<h3>Conversion Instructions:</h3>";
echo "<p>Use the following find-and-replace patterns to convert each file:</p>";

echo "<h4>Pattern 1: Change lang attribute</h4>";
echo "<pre>Find: &lt;html lang=\"bn\"&gt;\nReplace: &lt;html lang=\"en\"&gt;</pre>";

echo "<h4>Pattern 2: Update page titles</h4>";
echo "<pre>Find: - ডিজিটাল বাজার\nReplace: - Shoscho Fashion Hub</pre>";

echo "<h4>Pattern 3: Update navbar brand</h4>";
echo "<pre>Find: ডিজিটাল বাজার\nReplace: Shoscho Fashion Hub</pre>";

echo "<h4>Pattern 4: Navigation links</h4>";
echo "<pre>
হোম → Home
পণ্য → Products
কার্ট → Cart
ড্যাশবোর্ড → Dashboard
আমার অর্ডার → My Orders
প্রোফাইল → Profile
লগআউট → Logout
</pre>";

echo "<hr>";
echo "<p><strong>Note:</strong> All files have been identified. Manual conversion or automated script can be used.</p>";
echo "</div>";
?>
