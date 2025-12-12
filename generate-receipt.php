<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = intval($_GET['order_id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($order_id === 0) {
    redirect('dashboard.php');
}

// Get order
$order_query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = $conn->query($order_query);

if ($order_result->num_rows === 0) {
    redirect('dashboard.php');
}

$order = $order_result->fetch_assoc();

// Get order items
$items_query = "SELECT * FROM order_items WHERE order_id = $order_id";
$items_result = $conn->query($items_query);
$items = [];
while ($row = $items_result->fetch_assoc()) {
    $items[] = $row;
}

// Build HTML content
$html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt - ' . htmlspecialchars($order['order_number']) . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: white; }
        .container { max-width: 900px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 15px; }
        .header h1 { margin: 0; font-size: 24px; color: #333; }
        .header p { margin: 5px 0; color: #666; }
        .section { margin-bottom: 25px; }
        .section-title { font-weight: bold; font-size: 13px; background: #f0f0f0; padding: 8px; margin-bottom: 10px; }
        .info-row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 12px; border-bottom: 1px solid #eee; }
        .info-label { font-weight: bold; width: 35%; }
        .info-value { width: 65%; text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 12px; }
        th { background: #f0f0f0; padding: 8px; text-align: left; border-bottom: 2px solid #333; font-weight: bold; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; }
        .totals { margin-left: auto; width: 350px; }
        .total-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 12px; }
        .total-row.final { border-top: 2px solid #333; border-bottom: 2px solid #333; font-weight: bold; font-size: 13px; padding: 8px 0; }
        .footer { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 11px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Shoscho Fashion Hub</h1>
            <p>Receipt / Invoice</p>
        </div>

        <div class="section">
            <div class="section-title">ORDER INFORMATION</div>
            <div class="info-row">
                <div class="info-label">Order Number:</div>
                <div class="info-value">' . htmlspecialchars($order['order_number']) . '</div>
            </div>
            <div class="info-row">
                <div class="info-label">Order Date:</div>
                <div class="info-value">' . date('F d, Y H:i', strtotime($order['created_at'])) . '</div>
            </div>
            <div class="info-row">
                <div class="info-label">Customer Email:</div>
                <div class="info-value">' . htmlspecialchars($order['customer_email']) . '</div>
            </div>
            <div class="info-row">
                <div class="info-label">Customer Phone:</div>
                <div class="info-value">' . htmlspecialchars($order['customer_phone']) . '</div>
            </div>
            <div class="info-row">
                <div class="info-label">Shipping Address:</div>
                <div class="info-value">' . htmlspecialchars($order['shipping_address']) . '</div>
            </div>
            <div class="info-row">
                <div class="info-label">Payment Method:</div>
                <div class="info-value">' . ucfirst(str_replace('_', ' ', $order['payment_method'])) . '</div>
            </div>
            <div class="info-row">
                <div class="info-label">Payment Status:</div>
                <div class="info-value"><strong>' . strtoupper($order['payment_status']) . '</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Order Status:</div>
                <div class="info-value"><strong>' . strtoupper($order['order_status']) . '</strong></div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">ORDER ITEMS</div>
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>';

foreach ($items as $item) {
    $item_total = $item['product_price'] * $item['quantity'];
    $html .= '
                    <tr>
                        <td>' . htmlspecialchars($item['product_name']) . '</td>
                        <td>' . CURRENCY_SYMBOL . number_format($item['product_price'], 2) . '</td>
                        <td>' . $item['quantity'] . '</td>
                        <td>' . CURRENCY_SYMBOL . number_format($item_total, 2) . '</td>
                    </tr>';
}

$html .= '
                </tbody>
            </table>
        </div>

        <div class="section">
            <div class="section-title">PAYMENT SUMMARY</div>
            <div class="totals">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>' . CURRENCY_SYMBOL . number_format($order['total_amount'], 2) . '</span>
                </div>
                <div class="total-row">
                    <span>Tax (' . TAX_PERCENTAGE . '%):</span>
                    <span>' . CURRENCY_SYMBOL . number_format($order['tax_amount'], 2) . '</span>
                </div>
                <div class="total-row">
                    <span>Discount:</span>
                    <span>-' . CURRENCY_SYMBOL . number_format($order['discount_amount'], 2) . '</span>
                </div>
                <div class="total-row final">
                    <span>FINAL TOTAL:</span>
                    <span>' . CURRENCY_SYMBOL . number_format($order['final_amount'], 2) . '</span>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for your purchase!</p>
            <p>For support, contact us at info@shoscho.com</p>
            <p>Generated on: ' . date('F d, Y H:i:s') . '</p>
        </div>
    </div>
</body>
</html>';

// Save HTML to temporary file
$temp_file = sys_get_temp_dir() . '/receipt_' . time() . '.html';
file_put_contents($temp_file, $html);

// Try to convert using wkhtmltopdf if available
$pdf_output = null;
$wkhtmltopdf_paths = [
    'C:\\Program Files\\wkhtmltopdf\\bin\\wkhtmltopdf.exe',
    'C:\\Program Files (x86)\\wkhtmltopdf\\bin\\wkhtmltopdf.exe',
    '/usr/local/bin/wkhtmltopdf',
    '/usr/bin/wkhtmltopdf'
];

foreach ($wkhtmltopdf_paths as $path) {
    if (file_exists($path)) {
        $temp_pdf = sys_get_temp_dir() . '/receipt_' . time() . '.pdf';
        $command = "\"$path\" \"$temp_file\" \"$temp_pdf\" 2>&1";
        exec($command, $output, $return_code);
        
        if (file_exists($temp_pdf) && filesize($temp_pdf) > 0) {
            $pdf_output = file_get_contents($temp_pdf);
            unlink($temp_pdf);
            break;
        }
    }
}

// If wkhtmltopdf failed, output HTML as downloadable file (user can print to PDF)
if (!$pdf_output) {
    // Save as HTML file that user can open and print to PDF
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: attachment; filename="receipt-' . $order['order_number'] . '.html"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo $html;
    unlink($temp_file);
    exit;
}

// Output PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="receipt-' . $order['order_number'] . '.pdf"');
header('Content-Length: ' . strlen($pdf_output));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

echo $pdf_output;
unlink($temp_file);
?>
