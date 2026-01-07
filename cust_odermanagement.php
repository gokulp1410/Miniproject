<?php
session_start();
include('connection.php');

// Check if user is logged in
if (!isset($_SESSION['login_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

// Process order cancellation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_order'])) {
    $ordermaster_id = intval($_POST['ordermaster_id']);
    
    // Check if order belongs to the customer and is pending
    $check_order_query = "SELECT * FROM tblordermaster WHERE ordermaster_id = $ordermaster_id AND customer_id = $customer_id AND order_status = 'Pending'";
    $check_result = mysqli_query($conn, $check_order_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Update order status to Cancelled
        $cancel_query = "UPDATE tblordermaster SET order_status = 'Cancelled' WHERE ordermaster_id = $ordermaster_id";
        
        if (mysqli_query($conn, $cancel_query)) {
            // Restore stock for order items
            $restore_stock_query = "UPDATE tblproductsize ps 
                                   JOIN tblorder o ON ps.productsizeid = o.productsizeid 
                                   SET ps.stock = ps.stock + o.quantity 
                                   WHERE o.ordermaster_id = $ordermaster_id";
            mysqli_query($conn, $restore_stock_query);

            $paymentupdate="update tblpayment set payment_status='Refunded'";
            mysqli_query($conn, $paymentupdate);
            
            $success_message = "Order #$ordermaster_id has been cancelled successfully.";
        } else {
            $error_message = "Error cancelling order: " . mysqli_error($conn);
        }
    } else {
        $error_message = "Order not found or cannot be cancelled.";
    }
}

// Process review submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $ordermaster_id = intval($_POST['ordermaster_id']);
    $product_id = intval($_POST['product_id']);
    $rating = intval($_POST['rating']);
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);
    
    // Check if order is delivered and belongs to customer
    $check_order_query = "SELECT * FROM tblordermaster om 
                         JOIN tblorder o ON om.ordermaster_id = o.ordermaster_id 
                         WHERE om.ordermaster_id = $ordermaster_id 
                         AND om.customer_id = $customer_id 
                         AND om.order_status = 'Delivered'
                         AND o.productsizeid IN (SELECT productsizeid FROM tblproductsize WHERE productid = $product_id)";
    $check_result = mysqli_query($conn, $check_order_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Check if review already exists
        $check_review_query = "SELECT * FROM tblreviews WHERE ordermaster_id = $ordermaster_id AND product_id = $product_id AND customer_id = $customer_id";
        $review_result = mysqli_query($conn, $check_review_query);
        
        if (mysqli_num_rows($review_result) > 0) {
            // Update existing review
            $update_review = "UPDATE tblreviews SET rating = $rating, review_text = '$review_text', review_date = NOW() 
                             WHERE ordermaster_id = $ordermaster_id AND product_id = $product_id AND customer_id = $customer_id";
            if (mysqli_query($conn, $update_review)) {
                $success_message = "Your review has been updated successfully!";
            } else {
                $error_message = "Error updating review: " . mysqli_error($conn);
            }
        } else {
            // Insert new review
            $insert_review = "INSERT INTO tblreviews (ordermaster_id, product_id, customer_id, rating, review_text, review_date) 
                             VALUES ($ordermaster_id, $product_id, $customer_id, $rating, '$review_text', NOW())";
            if (mysqli_query($conn, $insert_review)) {
                $success_message = "Thank you for your review!";
            } else {
                $error_message = "Error submitting review: " . mysqli_error($conn);
            }
        }
    } else {
        $error_message = "Invalid order or product for review.";
    }
}

// Fetch customer orders
$orders_query = "SELECT om.*, a.name as address_name, a.phone_number, p.payment_method, p.payment_status 
                 FROM tblordermaster om 
                 JOIN tbladdress a ON om.address_id = a.address_id 
                 JOIN tblpayment p ON om.ordermaster_id = p.ordermaster_id 
                 WHERE om.customer_id = $customer_id 
                 ORDER BY om.order_date DESC, om.ordermaster_id DESC";
$orders_result = mysqli_query($conn, $orders_query);
$orders = [];
while ($order = mysqli_fetch_assoc($orders_result)) {
    $orders[] = $order;
}

// Fetch reviews for products in delivered orders
$reviews = [];
foreach ($orders as $order) {
    if ($order['order_status'] == 'Delivered') {
        $order_id = $order['ordermaster_id'];
        $review_query = "SELECT r.*, p.productname 
                        FROM tblreviews r 
                        JOIN tblproduct p ON r.product_id = p.productid 
                        WHERE r.ordermaster_id = $order_id AND r.customer_id = $customer_id";
        $review_result = mysqli_query($conn, $review_query);
        while ($review = mysqli_fetch_assoc($review_result)) {
            $reviews[$order_id][$review['product_id']] = $review;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>PET PARADISE - Order Management</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="indexstyle/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Roboto:wght@700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="indexstyle/lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="indexstyle/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="indexstyle/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="indexstyle/css/style.css" rel="stylesheet">

    <style>
    :root {
        --primary: #7AB730;
        --secondary: #FFD33C;
        --light: #F3F3F3;
        --dark: #212121;
        --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    }

    .page-header {
        background: url('https://images.unsplash.com/photo-1548199973-03cce0bbc87b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80') center center/cover no-repeat;
        padding: 80px 0 60px;
        position: relative;
        margin-bottom: 50px;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
    }

    .page-header-content {
        position: relative;
        z-index: 1;
    }

    .order-container {
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }

    .section-title {
        font-weight: 600;
        margin-bottom: 20px;
        color: var(--dark);
        border-bottom: 2px solid var(--primary);
        padding-bottom: 10px;
    }

    .order-card {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        transition: all 0.3s;
    }

    .order-card:hover {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        border-color: var(--primary);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e9ecef;
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.875rem;
        margin-bottom: 5px;
    }

    .info-value {
        font-weight: 500;
        color: var(--dark);
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }

    .status-processing {
        background-color: #cce7ff;
        color: #004085;
        border: 1px solid #b3d7ff;
    }

    .status-shipped {
        background-color: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }

    .status-delivered {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status-cancelled {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .order-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .btn-view {
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 5px;
        padding: 8px 16px;
        font-size: 0.875rem;
        transition: all 0.3s;
    }

    .btn-view:hover {
        background: #689c25;
        transform: translateY(-2px);
    }

    .btn-cancel {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 8px 16px;
        font-size: 0.875rem;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background: #c82333;
        transform: translateY(-2px);
    }

    .btn-review {
        background: #17a2b8;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 8px 16px;
        font-size: 0.875rem;
        transition: all 0.3s;
    }

    .btn-review:hover {
        background: #138496;
        transform: translateY(-2px);
    }

    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .alert-error {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .order-summary-modal .modal-content {
        border-radius: 10px;
        border: none;
    }

    .order-summary-modal .modal-header {
        background: var(--primary);
        color: white;
        border-radius: 10px 10px 0 0;
    }

    .product-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e9ecef;
    }

    .product-img {
        width: 60px;
        height: 60px;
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
        font-size: 1.1rem;
        border-top: 2px solid var(--primary);
        padding-top: 10px;
        margin-top: 10px;
    }

    /* Review Modal Styles */
    .review-modal .modal-content {
        border-radius: 10px;
        border: none;
    }

    .review-modal .modal-header {
        background: var(--primary);
        color: white;
        border-radius: 10px 10px 0 0;
    }

    .rating-stars {
        display: flex;
        gap: 5px;
        margin-bottom: 15px;
    }

    .star {
        font-size: 2rem;
        color: #ddd;
        cursor: pointer;
        transition: color 0.2s;
    }

    .star:hover,
    .star.active {
        color: #ffc107;
    }

    .review-textarea {
        width: 100%;
        min-height: 120px;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        resize: vertical;
        font-family: inherit;
    }

    .review-item {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        border-left: 4px solid var(--primary);
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .review-product {
        font-weight: 600;
        color: var(--dark);
    }

    .review-rating {
        color: #ffc107;
    }

    .review-date {
        font-size: 0.875rem;
        color: #6c757d;
    }

    .review-text {
        color: #495057;
        line-height: 1.5;
    }

    @media (max-width: 768px) {
        .order-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .order-info {
            grid-template-columns: 1fr;
        }

        .order-actions {
            flex-direction: column;
        }
    }
    </style>
</head>

<body>
    <!-- Navbar Start -->
    <?php include('usernav.php'); ?>
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5">
        <div class="container page-header-content">
            <div class="border-start border-5 border-light ps-4 mb-4" style="max-width: 600px;">
                <h6 class="text-light text-uppercase">Order Management</h6>
                <h1 class="display-5 text-uppercase text-white mb-0">Your Orders</h1>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="cust_home.php" class="text-light">Home</a></li>
                    <li class="breadcrumb-item active text-warning" aria-current="page">Order Management</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Order Management Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <?php if (isset($success_message)): ?>
            <div class="alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
            <div class="alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div class="order-container">
                <h3 class="section-title">Your Order History</h3>

                <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <h5 class="mb-1">Order #<?php echo $order['ordermaster_id']; ?></h5>
                            <p class="text-muted mb-0">Placed on
                                <?php echo date('F j, Y', strtotime($order['order_date'])); ?></p>
                        </div>
                        <div class="status-badge <?php echo 'status-' . strtolower($order['order_status']); ?>">
                            <?php echo $order['order_status']; ?>
                        </div>
                    </div>

                    <div class="order-info">
                        <div class="info-item">
                            <span class="info-label">Total Amount</span>
                            <span class="info-value">₹<?php echo number_format($order['total_amount'], 2); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Payment Method</span>
                            <span
                                class="info-value"><?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Payment Status</span>
                            <span class="info-value"><?php echo $order['payment_status']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Delivery To</span>
                            <span class="info-value"><?php echo $order['address_name']; ?></span>
                        </div>
                    </div>

                    <div class="order-actions">
                        <button type="button" class="btn-view"
                            onclick="viewOrderSummary(<?php echo $order['ordermaster_id']; ?>)">
                            <i class="bi bi-eye me-1"></i>View Summary
                        </button>

                        <?php if ($order['order_status'] == 'Pending'): ?>
                        <form method="POST" style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to cancel this order?')">
                            <input type="hidden" name="ordermaster_id" value="<?php echo $order['ordermaster_id']; ?>">
                            <button type="submit" name="cancel_order" class="btn-cancel">
                                <i class="bi bi-x-circle me-1"></i>Cancel Order
                            </button>
                        </form>
                        <?php endif; ?>

                        <?php if ($order['order_status'] == 'Delivered'): ?>
                        <button type="button" class="btn-review"
                            onclick="openReviewModal(<?php echo $order['ordermaster_id']; ?>)">
                            <i class="bi bi-star me-1"></i>Review Products
                        </button>
                        <?php endif; ?>
                    </div>

                    <!-- Display existing reviews for this order -->
                    <?php if ($order['order_status'] == 'Delivered' && isset($reviews[$order['ordermaster_id']])): ?>
                    <div class="mt-3">
                        <h6 class="mb-2">Your Reviews:</h6>
                        <?php foreach ($reviews[$order['ordermaster_id']] as $review): ?>
                        <div class="review-item">
                            <div class="review-header">
                                <span class="review-product"><?php echo $review['productname']; ?></span>
                                <div>
                                    <span class="review-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?php echo $i <= $review['rating'] ? '-fill' : ''; ?>"></i>
                                        <?php endfor; ?>
                                    </span>
                                    <small
                                        class="review-date"><?php echo date('M j, Y', strtotime($review['review_date'])); ?></small>
                                </div>
                            </div>
                            <p class="review-text mb-0"><?php echo htmlspecialchars($review['review_text']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-cart-x"></i>
                    <h4>No Orders Found</h4>
                    <p>You haven't placed any orders yet. Start shopping to see your orders here.</p>
                    <a href="cust_product.php" class="btn btn-primary mt-3">
                        <i class="bi bi-bag me-2"></i>Start Shopping
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Order Management End -->

    <!-- Order Summary Modal -->
    <div class="modal fade order-summary-modal" id="orderSummaryModal" tabindex="-1"
        aria-labelledby="orderSummaryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderSummaryModalLabel">Order Summary</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="orderSummaryContent">
                    <!-- Order summary content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Review Modal -->
    <div class="modal fade review-modal" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reviewModalLabel">Review Products</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="reviewModalContent">
                    <!-- Review content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <?php include('indexfooter.php'); ?>
    <!-- Footer End -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="indexstyle/lib/easing/easing.min.js"></script>
    <script src="indexstyle/lib/waypoints/waypoints.min.js"></script>
    <script src="indexstyle/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="indexstyle/js/main.js"></script>

    <script>
    function viewOrderSummary(orderId) {
        // Show loading state
        document.getElementById('orderSummaryContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading order details...</p>
                </div>
            `;

        // Fetch order summary via AJAX
        fetch('get_order_summary.php?order_id=' + orderId)
            .then(response => response.text())
            .then(data => {
                document.getElementById('orderSummaryContent').innerHTML = data;
            })
            .catch(error => {
                document.getElementById('orderSummaryContent').innerHTML = `
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Error loading order details. Please try again.
                        </div>
                    `;
            });

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('orderSummaryModal'));
        modal.show();
    }

    function openReviewModal(orderId) {
        // Show loading state
        document.getElementById('reviewModalContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading products for review...</p>
                </div>
            `;

        // Fetch products for review via AJAX
        fetch('get_order_products.php?order_id=' + orderId)
            .then(response => response.text())
            .then(data => {
                document.getElementById('reviewModalContent').innerHTML = data;
                initializeStarRating();
            })
            .catch(error => {
                document.getElementById('reviewModalContent').innerHTML = `
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Error loading products. Please try again.
                        </div>
                    `;
            });

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
        modal.show();
    }

    function initializeStarRating() {
        // Initialize star rating functionality
        document.querySelectorAll('.rating-stars .star').forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                const productId = this.closest('.review-form').getAttribute('data-product-id');
                const stars = this.parentElement.querySelectorAll('.star');

                // Update stars visually
                stars.forEach((s, index) => {
                    if (index < rating) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });

                // Update hidden input
                document.getElementById(`rating_${productId}`).value = rating;
            });
        });
    }

    function submitReview(form) {
        const formData = new FormData(form);

        fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (response.ok) {
                    location.reload(); // Reload page to show updated reviews
                } else {
                    alert('Error submitting review. Please try again.');
                }
            })
            .catch(error => {
                alert('Error submitting review. Please try again.');
            });

        return false; // Prevent default form submission
    }
    </script>
</body>

</html>