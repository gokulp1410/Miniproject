<?php
session_start();
include('connection.php');

// Check if user is logged in
if (!isset($_SESSION['login_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id'])) {
    header("Location: cart.php");
    exit();
}

$order_id = $_GET['order_id'];
$customer_id = $_SESSION['customer_id'];

// Fetch order details
$order_query = "SELECT om.*, a.*, c.name as customer_name, c.contact_no 
                FROM tblordermaster om 
                JOIN tbladdress a ON om.address_id = a.address_id 
                JOIN customer c ON om.customer_id = c.customer_id 
                WHERE om.ordermaster_id = $order_id AND om.customer_id = $customer_id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    die("Order not found or access denied.");
}

// Fetch order items
$items_query = "SELECT o.*, p.productname, p.image, ps.size, ps.price, b.brandname 
                FROM tblorder o 
                JOIN tblproductsize ps ON o.productsizeid = ps.productsizeid 
                JOIN tblproduct p ON ps.productid = p.productid 
                JOIN tblbrand b ON p.brand_id = b.brand_id 
                WHERE o.ordermaster_id = $order_id";
$items_result = mysqli_query($conn, $items_query);
$order_items = [];
while ($item = mysqli_fetch_assoc($items_result)) {
    $order_items[] = $item;
}

// Calculate amounts
$total_amount = $order['total_amount'];
$subtotal = $total_amount - 5 - ($total_amount * 0.1);
$tax = $total_amount * 0.1;
$shipping = 5.00;

// Include TCPDF library
require_once('tcpdf_6_3_2/tcpdf/tcpdf.php');

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('PET PARADISE');
$pdf->SetAuthor('PET PARADISE');
$pdf->SetTitle('Invoice #' . $order_id);
$pdf->SetSubject('Order Invoice');

// Set margins
$pdf->SetMargins(15, 15, 15);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(10);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Add a page
$pdf->AddPage();

// Content
$html = '
<style>
    .header {
        background-color: #7AB730;
        color: white;
        padding: 15px;
        text-align: center;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .section {
        margin-bottom: 15px;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
    }
    .table th {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        padding: 8px;
        text-align: left;
    }
    .table td {
        border: 1px solid #dee2e6;
        padding: 8px;
    }
    .summary {
        width: 50%;
        margin-left: auto;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 5px;
    }
    .total {
        font-weight: bold;
        border-top: 2px solid #7AB730;
        padding-top: 5px;
    }
</style>

<div class="header">
    <h1>PET PARADISE</h1>
    <p>Your Trusted Pet Care Partner</p>
    <p>123 Pet Street, Animal City | Phone: (123) 456-7890</p>
</div>

<h2>Invoice #' . $order_id . '</h2>
<p>Date: ' . date('F j, Y', strtotime($order['order_date'])) . '</p>

<div class="section">
    <h3>Order Details</h3>
    <p><strong>Order Number:</strong> #' . $order_id . '</p>
    <p><strong>Order Date:</strong> ' . date('F j, Y', strtotime($order['order_date'])) . '</p>
    <p><strong>Order Status:</strong> Processing</p>
</div>

<div class="section">
    <h3>Customer Information</h3>
    <p><strong>Name:</strong> ' . $order['customer_name'] . '</p>
    <p><strong>Contact:</strong> ' . $order['contact_no'] . '</p>
</div>

<div class="section">
    <h3>Delivery Address</h3>
    <p>' . $order['name'] . '</p>
    <p>' . $order['house_name'] . '</p>
    <p>' . $order['place'] . ', ' . $order['district'] . '</p>
    <p>' . $order['landmark'] . '</p>
    <p>Pincode: ' . $order['pincode'] . '</p>
    <p>Phone: ' . $order['phone_number'] . '</p>
</div>

<h3>Order Items</h3>
<table class="table">
    <thead>
        <tr>
            <th>Product</th>
            <th>Brand</th>
            <th>Size</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>';

foreach ($order_items as $item) {
    $html .= '
        <tr>
            <td>' . $item['productname'] . '</td>
            <td>' . $item['brandname'] . '</td>
            <td>' . $item['size'] . '</td>
            <td>$' . number_format($item['price'], 2) . '</td>
            <td>' . $item['quantity'] . '</td>
            <td>$' . number_format($item['total_price'], 2) . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>

<div class="summary">
    <div class="summary-row">
        <span>Subtotal:</span>
        <span>$' . number_format($subtotal, 2) . '</span>
    </div>
    <div class="summary-row">
        <span>Shipping:</span>
        <span>$' . number_format($shipping, 2) . '</span>
    </div>
    <div class="summary-row">
        <span>Tax (10%):</span>
        <span>$' . number_format($tax, 2) . '</span>
    </div>
    <div class="summary-row total">
        <span>Total Amount:</span>
        <span>$' . number_format($total_amount, 2) . '</span>
    </div>
</div>

<div class="section">
    <h3>Important Information</h3>
    <p>Your order will be processed within 24 hours. For any queries, contact us at support@petparadise.com.</p>
    <p>Thank you for shopping with PET PARADISE!</p>
</div>';

// Output HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// Close and output PDF document
$pdf->Output('invoice_' . $order_id . '.pdf', 'D');
?>