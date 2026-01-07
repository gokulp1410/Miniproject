<?php
session_start();
include('connection.php');

// Check if user is logged in
if (!isset($_SESSION['login_id'])) {
    die('Unauthorized access');
}

$customer_id = $_SESSION['customer_id'];
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
    die('Invalid order ID');
}

// Verify order belongs to customer
$verify_query = "SELECT * FROM tblordermaster WHERE ordermaster_id = $order_id AND customer_id = $customer_id";
$verify_result = mysqli_query($conn, $verify_query);

if (mysqli_num_rows($verify_result) == 0) {
    die('Order not found');
}

// Fetch order details
$order_query = "SELECT om.*, a.*, p.payment_method, p.payment_status 
                FROM tblordermaster om 
                JOIN tbladdress a ON om.address_id = a.address_id 
                JOIN tblpayment p ON om.ordermaster_id = p.ordermaster_id 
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

// Calculate amounts
$subtotal = 0;
foreach ($order_items as $item) {
    $subtotal += $item['total_price'];
}
$shipping = 25.00;
$tax = $subtotal * 0.1;
$total = $subtotal + $shipping + $tax;
?>

<div class="row">
    <div class="col-md-6">
        <div class="mb-4">
            <h6>Order Information</h6>
            <p class="mb-1"><strong>Order #:</strong> <?php echo $order['ordermaster_id']; ?></p>
            <p class="mb-1"><strong>Order Date:</strong> <?php echo date('F j, Y', strtotime($order['order_date'])); ?></p>
            <p class="mb-1"><strong>Status:</strong> <?php echo $order['order_status']; ?></p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-4">
            <h6>Payment Information</h6>
            <p class="mb-1"><strong>Method:</strong> <?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></p>
            <p class="mb-1"><strong>Status:</strong> <?php echo $order['payment_status']; ?></p>
            <p class="mb-0"><strong>Total Paid:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-4">
            <h6>Delivery Address</h6>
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
    <h6>Order Items</h6>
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
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['productname']; ?>" class="product-img">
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
            <span>Total</span>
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
            <span>₹<?php echo number_format($total, 2); ?></span>
        </div>
    </div>
</div>