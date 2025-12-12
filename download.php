<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$download_id = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($download_id === 0) {
    die('Invalid download ID');
}

// Get download record
$download_query = "SELECT d.*, p.file_path, p.name FROM downloads d 
                  JOIN products p ON d.product_id = p.id 
                  WHERE d.id = $download_id AND d.user_id = $user_id";
$download_result = $conn->query($download_query);

if ($download_result->num_rows === 0) {
    die('Download not found or unauthorized');
}

$download = $download_result->fetch_assoc();

// Check if download has expired
if ($download['expires_at'] && strtotime($download['expires_at']) < time()) {
    die('Download link has expired');
}

// Check download count limit
if ($download['download_count'] >= 5) {
    die('Download limit exceeded');
}

// Update download count and last download time
$update_query = "UPDATE downloads SET download_count = download_count + 1, last_downloaded_at = NOW() WHERE id = $download_id";
$conn->query($update_query);

// Serve the file
$file_path = PRODUCT_UPLOAD_DIR . $download['file_path'];

if (!file_exists($file_path)) {
    die('File not found');
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($download['name']) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($file_path));

readfile($file_path);
exit;
?>
