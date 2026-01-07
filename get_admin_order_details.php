<?php
include('connection.php');

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
    die('Invalid order ID');
}

// Fetch order details
$order_query = "
    SELECT 
        om.*,
        c.name as customer_name,
        c.contact_no,
        p.payment_method,
        p.payment_status,
        p.payment_date,
        a.*
    FROM tblordermaster om
    JOIN customer c ON om.customer_id = c.customer_id
    JOIN tblpayment p ON om.ordermaster_id = p.ordermaster_id
    JOIN tbladdress a ON om.address_id = a.address_id
    WHERE om.ordermaster_id = $order_id
";

$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

// Fetch order items
$items_query = "
    SELECT 
        o.*,
        p.productname,
        p.image,
        ps.size,
        ps.price,
        b.brandname
    FROM tblorder o
    JOIN tblproductsize ps ON o.productsizeid = ps.productsizeid
    JOIN tblproduct p ON ps.productid = p.productid
    JOIN tblbrand b ON p.brand_id = b.brand_id
    WHERE o.ordermaster_id = $order_id
";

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

<div class="order-details">
    <div class="row" style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div class="col" style="flex: 1;">
            <h4>Order Information</h4>
            <p><strong>Order #:</strong> <?php echo $order['ordermaster_id']; ?></p>
            <p><strong>Order Date:</strong> <?php echo date('F j, Y', strtotime($order['order_date'])); ?></p>
            <p><strong>Status:</strong> 
                <span class="badge badge-<?php 
                    switch($order['order_status']) {
                        case 'Pending': echo 'warning'; break;
                        case 'Processing': echo 'info'; break;
                        case 'Shipped': echo 'primary'; break;
                        case 'Delivered': echo 'success'; break;
                        case 'Cancelled': echo 'danger'; break;
                        default: echo 'secondary';
                    }
                ?>"><?php echo $order['order_status']; ?></span>
            </p>
        </div>
        
        <div class="col" style="flex: 1;">
            <h4>Payment Information</h4>
            <p><strong>Method:</strong> <?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></p>
            <p><strong>Status:</strong> 
                <span class="badge badge-<?php echo $order['payment_status'] == 'Completed' ? 'success' : 'warning'; ?>">
                    <?php echo $order['payment_status']; ?>
                </span>
            </p>
            <p><strong>Payment Date:</strong> <?php echo date('F j, Y', strtotime($order['payment_date'])); ?></p>
        </div>
    </div>
    
    <div class="row" style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div class="col" style="flex: 1;">
            <h4>Customer Information</h4>
            <p><strong>Name:</strong> <?php echo $order['customer_name']; ?></p>
            <p><strong>Contact:</strong> <?php echo $order['contact_no']; ?></p>
        </div>
        
        <div class="col" style="flex: 1;">
            <h4>Delivery Address</h4>
            <p><strong><?php echo $order['name']; ?></strong></p>
            <p><?php echo $order['house_name']; ?></p>
            <p><?php echo $order['place'] . ', ' . $order['district']; ?></p>
            <p><?php echo $order['landmark']; ?></p>
            <p>Pincode: <?php echo $order['pincode']; ?></p>
            <p>Phone: <?php echo $order['phone_number']; ?></p>
            <?php if (!empty($order['order_note'])): ?>
                <p><strong>Note:</strong> <?php echo $order['order_note']; ?></p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="order-items">
        <h4>Order Items</h4>
        <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 10px; text-align: left;">Product</th>
                    <th style="padding: 10px; text-align: left;">Brand</th>
                    <th style="padding: 10px; text-align: left;">Size</th>
                    <th style="padding: 10px; text-align: left;">Price</th>
                    <th style="padding: 10px; text-align: left;">Qty</th>
                    <th style="padding: 10px; text-align: left;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['productname']; ?>" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                            <span><?php echo $item['productname']; ?></span>
                        </div>
                    </td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?php echo $item['brandname']; ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?php echo $item['size']; ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;">₹<?php echo number_format($item['price'], 2); ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?php echo $item['quantity']; ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;">₹<?php echo number_format($item['total_price'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                <span>Subtotal:</span>
                <span>₹<?php echo number_format($subtotal, 2); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                <span>Shipping:</span>
                <span>₹<?php echo number_format($shipping, 2); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                <span>Tax (10%):</span>
                <span>₹<?php echo number_format($tax, 2); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 1.1em; border-top: 1px solid #ddd; padding-top: 10px;">
                <span>Total Amount:</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>
        </div>
    </div>
</div>