<?php
session_start();
include('connection.php');

// Check if user is logged in
if (!isset($_SESSION['login_id'])) {
    header("Location: login.php");
    exit();
}

// Check if there's a recent order
if (!isset($_SESSION['last_order_id'])) {
    header("Location: cart.php");
    exit();
}

 $order_id = $_SESSION['last_order_id'];
 $total_amount = $_SESSION['last_order_total'];
 $payment_method = $_SESSION['last_payment_method'];
 $payment_status = $_SESSION['last_payment_status'];

// Fetch order details
 $order_query = "SELECT om.*, a.*, c.name as customer_name, c.contact_no 
                FROM tblordermaster om 
                JOIN tbladdress a ON om.address_id = a.address_id 
                JOIN customer c ON om.customer_id = c.customer_id 
                WHERE om.ordermaster_id = $order_id";
 $order_result = mysqli_query($conn, $order_query);
 $order = mysqli_fetch_assoc($order_result);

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

// Calculate shipping and tax
 $shipping = 25.00;
 $tax = $total_amount * 0.1;
 $subtotal = $total_amount-($tax);

// Verify the total matches what was stored
 $calculated_total = $subtotal + $shipping + $tax;

// If there's a mismatch, use the calculated values from session if available
if (isset($_SESSION['calculated_shipping']) && isset($_SESSION['calculated_tax']) && isset($_SESSION['calculated_subtotal'])) {
    $shipping = $_SESSION['calculated_shipping'];
    $tax = $_SESSION['calculated_tax'];
    $subtotal = $_SESSION['calculated_subtotal'];

    // Clean up session variables
    unset($_SESSION['calculated_shipping']);
    unset($_SESSION['calculated_tax']);
    unset($_SESSION['calculated_subtotal']);
}

// Final verification - ensure displayed amounts add up correctly
 $verified_total = $subtotal + $shipping + $tax;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - PET PARADISE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    .confirmation-container {
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }

    .success-icon {
        font-size: 5rem;
        color: #28a745;
    }

    .order-details {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .product-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e9ecef;
    }

    .product-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        margin-right: 15px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .summary-total {
        font-weight: 700;
        font-size: 1.2rem;
        border-top: 2px solid #7AB730;
        padding-top: 10px;
        margin-top: 10px;
    }

    .bill-header {
        background-color: #7AB730;
        color: white;
        padding: 20px;
        border-radius: 10px 10px 0 0;
    }

    @media print {
        .no-print {
            display: none !important;
        }

        body {
            background-color: white !important;
            font-size: 12pt;
        }

        .confirmation-container {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            padding: 15px !important;
        }

        .container {
            width: 100% !important;
            max-width: 100% !important;
        }
    }
    </style>
</head>

<body>
    <!-- Navbar Start -->
    <?php include('usernav.php'); ?>
    <!-- Navbar End -->

    <div class="container py-5">
        <div class="confirmation-container">
            <!-- Printable Bill Section -->
            <div id="printableBill">
                <div class="bill-header text-center mb-4">
                    <h1 class="mb-1">PET PARADISE</h1>
                    <p class="mb-0">Your Trusted Pet Care Partner</p>
                    <p class="mb-0">123 Pet Street, Animal City</p>
                    <p class="mb-0">Phone: (123) 456-7890 | Email: info@petparadise.com</p>
                </div>

                <div class="text-center mb-4">
                    <i class="bi bi-check-circle-fill success-icon"></i>
                    <h1 class="mt-3">Order Confirmed!</h1>
                    <p class="lead">Thank you for your purchase. Your order has been placed successfully.</p>
                    <p class="text-muted">Order ID: #<?php echo $order_id; ?></p>
                    <p class="text-muted">Order Date: <?php echo date('F j, Y'); ?></p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="order-details">
                            <h4>Order Details</h4>
                            <p><strong>Order Number:</strong> #<?php echo $order_id; ?></p>
                            <p><strong>Order Date:</strong> <?php echo date('F j, Y'); ?></p>
                            <p><strong>Payment Method:</strong>
                                <?php echo ucwords(str_replace('_', ' ', $payment_method)); ?></p>
                            <p><strong>Payment Status:</strong> <?php echo $payment_status; ?></p>
                            <p><strong>Order Status:</strong> Processing</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="order-details">
                            <h4>Customer Information</h4>
                            <p><strong>Name:</strong> <?php echo $order['customer_name']; ?></p>
                            <p><strong>Contact:</strong> <?php echo $order['contact_no']; ?></p>
                            <h5 class="mt-3">Delivery Address</h5>
                            <p class="mb-1"><strong><?php echo $order['name']; ?></strong></p>
                            <p class="mb-1"><?php echo $order['house_name']; ?></p>
                            <p class="mb-1"><?php echo $order['place'] . ', ' . $order['district']; ?></p>
                            <p class="mb-1"><?php echo $order['landmark']; ?></p>
                            <p class="mb-1">Pincode: <?php echo $order['pincode']; ?></p>
                            <p class="mb-0">Phone: <?php echo $order['phone_number']; ?></p>
                            <?php if (!empty($order['order_note'])): ?>
                            <p class="mb-0 mt-2"><strong>Note:</strong> <?php echo $order['order_note']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h4>Order Items</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Brand</th>
                                    <th>Size</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order_items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo $item['image']; ?>"
                                                alt="<?php echo $item['productname']; ?>" class="product-img">
                                            <span><?php echo $item['productname']; ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo $item['brandname']; ?></td>
                                    <td><?php echo $item['size']; ?></td>
                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>₹<?php echo number_format($item['total_price'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <div class="summary-item">
                            <span>Subtotal</span>
                            <span>₹<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <div class="summary-item">
                            <span>Shipping</span>
                            <span>₹<?php echo number_format($shipping, 2); ?></span>
                        </div>
                        <div class="summary-item">
                            <span>Tax (10%)</span>
                            <span>₹<?php echo number_format($tax, 2); ?></span>
                        </div>
                        <div class="summary-item summary-total">
                            <span>Total Amount</span>
                            <span>₹<?php echo number_format($verified_total, 2); ?></span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-light rounded">
                    <h5>Important Information</h5>
                    <ul class="mb-0">
                        <li>Your order will be processed within 24 hours</li>
                        <li>You will receive a confirmation email shortly</li>
                        <li>For any queries, contact us at support@petparadise.com</li>
                        <li>Expected delivery: 3-5 business days</li>
                    </ul>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted">Thank you for shopping with PET PARADISE!</p>
                </div>
            </div>

            <div class="d-flex justify-content-center gap-3 mt-4 no-print">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer me-2"></i>Print Bill
                </button>
                <a href="generate_pdf.php?order_id=<?php echo $order_id; ?>" class="btn btn-success">
                    <i class="bi bi-download me-2"></i>Download PDF
                </a>
                <a href="cust_product.php" class="btn btn-outline-secondary">
                    <i class="bi bi-house me-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <?php include('indexfooter.php'); ?>
    <!-- Footer End -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>