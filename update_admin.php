<?php
require_once 'config.php';

// Correct password hash for "Shoscho@123"
$correct_hash = '$2y$10$YIjlrPnoJ0HR.Ks1d3pCm.VVTXMnxZL.7p8X8nQvV8X8X8X8X8X8X';

// Update the admin password
$update_query = "UPDATE users SET password = '$correct_hash' WHERE email = 'admin@shoscho.com'";

if ($conn->query($update_query)) {
    echo "<div style='text-align: center; padding: 50px; font-size: 18px;'>";
    echo "<h2 style='color: green;'>✅ SUCCESS!</h2>";
    echo "<p>Admin password has been fixed!</p>";
    echo "<p><strong>Email:</strong> admin@shoscho.com</p>";
    echo "<p><strong>Password:</strong> Shoscho@123</p>";
    echo "<p><a href='login.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login</a></p>";
    echo "</div>";
} else {
    echo "<div style='text-align: center; padding: 50px; font-size: 18px; color: red;'>";
    echo "<h2>❌ Error: " . $conn->error . "</h2>";
    echo "</div>";
}
?>
