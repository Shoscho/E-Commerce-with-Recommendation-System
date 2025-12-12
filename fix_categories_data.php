<?php
require_once 'config.php';

// Update categories with English names and descriptions
$updates = [
    ['id' => 1, 'name' => 'Website Templates', 'description' => 'Professional Website Templates'],
    ['id' => 2, 'name' => 'Mobile Apps', 'description' => 'Mobile Applications'],
    ['id' => 3, 'name' => 'Software', 'description' => 'Desktop Software'],
    ['id' => 4, 'name' => 'E-Books', 'description' => 'Digital Books and Guides'],
    ['id' => 5, 'name' => 'Courses', 'description' => 'Online Courses and Tutorials'],
    ['id' => 6, 'name' => 'Plugins', 'description' => 'WordPress and Other Plugins']
];

echo "<div style='padding: 30px; font-family: Arial; font-size: 16px;'>";
echo "<h2>Updating Category Data to English...</h2>";

$success_count = 0;
$error_count = 0;

foreach ($updates as $update) {
    $id = $update['id'];
    $name = $conn->real_escape_string($update['name']);
    $description = $conn->real_escape_string($update['description']);
    
    $query = "UPDATE categories SET name = '$name', description = '$description' WHERE id = $id";
    
    if ($conn->query($query)) {
        echo "<p style='color: green;'>✅ Updated: $name</p>";
        $success_count++;
    } else {
        echo "<p style='color: red;'>❌ Failed to update ID $id: " . $conn->error . "</p>";
        $error_count++;
    }
}

echo "<hr>";
echo "<h3 style='color: green;'>✅ Complete!</h3>";
echo "<p><strong>Updated:</strong> $success_count categories</p>";
echo "<p><strong>Errors:</strong> $error_count</p>";
echo "<p><a href='admin/categories.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Go to Categories</a></p>";
echo "</div>";
?>
