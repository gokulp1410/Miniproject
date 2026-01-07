<?php
include('connection.php');

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['order_status']);
    
    $update_query = "UPDATE tblordermaster SET order_status = '$new_status' WHERE ordermaster_id = $order_id";
    
    if (mysqli_query($conn, $update_query)) {
        $success_message = "Order #$order_id status updated to $new_status successfully!";
    } else {
        $error_message = "Error updating order status: " . mysqli_error($conn);
    }
}

// Handle order deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_order'])) {
    $order_id = intval($_POST['order_id']);
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Delete from payment table first
        $delete_payment = "DELETE FROM tblpayment WHERE ordermaster_id = $order_id";
        mysqli_query($conn, $delete_payment);
        
        // Delete from order items
        $delete_order_items = "DELETE FROM tblorder WHERE ordermaster_id = $order_id";
        mysqli_query($conn, $delete_order_items);
        
        // Delete from order master
        $delete_order = "DELETE FROM tblordermaster WHERE ordermaster_id = $order_id";
        mysqli_query($conn, $delete_order);
        
        // Commit transaction
        mysqli_commit($conn);
        $success_message = "Order #$order_id deleted successfully!";
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($conn);
        $error_message = "Error deleting order: " . $e->getMessage();
    }
}

// Fetch all orders with customer and payment details
$orders_query = "
    SELECT 
        om.ordermaster_id,
        om.order_date,
        om.total_amount,
        om.order_status,
        c.name as customer_name,
        c.contact_no,
        p.payment_method,
        p.payment_status,
        a.name as address_name,
        a.phone_number as address_phone
    FROM tblordermaster om
    JOIN customer c ON om.customer_id = c.customer_id
    JOIN tblpayment p ON om.ordermaster_id = p.ordermaster_id
    JOIN tbladdress a ON om.address_id = a.address_id
    ORDER BY om.order_date DESC, om.ordermaster_id DESC
";

$orders_result = mysqli_query($conn, $orders_query);
$orders = [];
while ($order = mysqli_fetch_assoc($orders_result)) {
    $orders[] = $order;
}

// Get order counts for stats
$total_orders = count($orders);
$pending_orders = 0;
$completed_orders = 0;
$cancelled_orders = 0;

foreach ($orders as $order) {
    switch ($order['order_status']) {
        case 'Pending':
            $pending_orders++;
            break;
        case 'Delivered':
            $completed_orders++;
            break;
        case 'Cancelled':
            $cancelled_orders++;
            break;
    }
}
?>

<div class="page-header">
    <h1>Order Management</h1>
    <div class="breadcrumb">
        <a href="adminhome.php">Dashboard</a> / <span>Orders</span>
    </div>
</div>

<!-- Success/Error Messages -->
<?php if (isset($success_message)): ?>
<div class="alert alert-success"
    style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
</div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
<div class="alert alert-danger"
    style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
    <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
</div>
<?php endif; ?>

<!-- Order Statistics -->
<div class="stats-cards">
    <div class="stat-card">
        <div class="card-body">
            <div class="stat-icon bg-primary">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_orders; ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="card-body">
            <div class="stat-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $pending_orders; ?></h3>
                <p>Pending Orders</p>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="card-body">
            <div class="stat-icon bg-success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $completed_orders; ?></h3>
                <p>Completed Orders</p>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="card-body">
            <div class="stat-icon bg-danger">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $cancelled_orders; ?></h3>
                <p>Cancelled Orders</p>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="chart-card">
    <div class="card-header">
        <h4>All Orders</h4>
        <div class="filters" style="display: flex; gap: 10px; align-items: center;">
            <select id="statusFilter" class="form-control"
                style="padding: 5px 10px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">All Status</option>
                <option value="Pending">Pending</option>
                <option value="Processing">Processing</option>
                <option value="Shipped">Shipped</option>
                <option value="Delivered">Delivered</option>
                <option value="Cancelled">Cancelled</option>
            </select>
            <input type="text" id="searchOrders" placeholder="Search orders..."
                style="padding: 5px 10px; border-radius: 5px; border: 1px solid #ddd;">
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="ordersTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                    <?php foreach ($orders as $order): ?>
                    <tr data-status="<?php echo $order['order_status']; ?>">
                        <td><strong>#<?php echo $order['ordermaster_id']; ?></strong></td>
                        <td>
                            <div>
                                <strong><?php echo $order['customer_name']; ?></strong>
                                <br>
                                <small class="text-muted"><?php echo $order['contact_no']; ?></small>
                            </div>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                        <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td>
                            <span class="badge badge-info">
                                <?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                                    $payment_status_class = $order['payment_status'] == 'Completed' ? 'badge-success' : 'badge-warning';
                                    ?>
                            <span class="badge <?php echo $payment_status_class; ?>">
                                <?php echo $order['payment_status']; ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                                    $status_class = '';
                                    switch ($order['order_status']) {
                                        case 'Pending':
                                            $status_class = 'badge-warning';
                                            break;
                                        case 'Processing':
                                            $status_class = 'badge-info';
                                            break;
                                        case 'Shipped':
                                            $status_class = 'badge-primary';
                                            break;
                                        case 'Delivered':
                                            $status_class = 'badge-success';
                                            break;
                                        case 'Cancelled':
                                            $status_class = 'badge-danger';
                                            break;
                                        default:
                                            $status_class = 'badge-secondary';
                                    }
                                    ?>
                            <span class="badge <?php echo $status_class; ?>">
                                <?php echo $order['order_status']; ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons"
                                style="display: flex; gap: 5px; align-items: center; flex-wrap: wrap;">
                                <!-- View Details Button -->
                                <button class="btn btn-info btn-sm view-order"
                                    data-order-id="<?php echo $order['ordermaster_id']; ?>"
                                    style="background: rgba(77, 150, 255, 0.1); color: #4D96FF; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <!-- Status Update Form - Only show for active orders (not delivered or cancelled) -->
                                <?php if ($order['order_status'] != 'Delivered' && $order['order_status'] != 'Cancelled'): ?>
                                <form method="POST" style="display: inline;"
                                    onsubmit="return confirm('Update order status?')">
                                    <input type="hidden" name="order_id"
                                        value="<?php echo $order['ordermaster_id']; ?>">
                                    <select name="order_status" onchange="this.form.submit()"
                                        style="padding: 5px; border-radius: 4px; border: 1px solid #ddd; font-size: 0.8rem; min-width: 120px;">
                                        <option value="Pending"
                                            <?php echo $order['order_status'] == 'Pending' ? 'selected' : ''; ?>>Pending
                                        </option>
                                        <option value="Processing"
                                            <?php echo $order['order_status'] == 'Processing' ? 'selected' : ''; ?>>
                                            Processing</option>
                                        <option value="Shipped"
                                            <?php echo $order['order_status'] == 'Shipped' ? 'selected' : ''; ?>>Shipped
                                        </option>
                                        <option value="Delivered"
                                            <?php echo $order['order_status'] == 'Delivered' ? 'selected' : ''; ?>>
                                            Delivered</option>
                                        <option value="Cancelled"
                                            <?php echo $order['order_status'] == 'Cancelled' ? 'selected' : ''; ?>>
                                            Cancelled</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                                <?php else: ?>
                                <!-- Show static status text for final status orders -->
                                <span
                                    style="padding: 5px 10px; border-radius: 4px; background: #f8f9fa; font-size: 0.8rem; min-width: 120px; text-align: center; display: inline-block;">
                                    <strong><?php echo $order['order_status']; ?></strong>
                                    <br>
                                    <small style="color: #6c757d;">Final Status</small>
                                </span>
                                <?php endif; ?>

                                <!-- Delete Button - Show for all orders or restrict as needed -->
                                <form method="POST" style="display: inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.')">
                                    <input type="hidden" name="order_id"
                                        value="<?php echo $order['ordermaster_id']; ?>">
                                    <button type="submit" name="delete_order" class="btn btn-danger btn-sm"
                                        style="background: rgba(255, 107, 107, 0.1); color: #FF6B6B; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;"
                                        title="Delete Order">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 20px;">
                            <i class="fas fa-shopping-cart"
                                style="font-size: 3rem; color: #ddd; margin-bottom: 10px;"></i>
                            <p>No orders found</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div id="orderDetailsModal" class="modal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="modal-content"
        style="background: white; padding: 20px; border-radius: 10px; max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div class="modal-header"
            style="display: flex; justify-content: between; align-items: center; margin-bottom: 20px;">
            <h3>Order Details</h3>
            <button onclick="closeModal()"
                style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        <div id="orderDetailsContent">
            <!-- Order details will be loaded here -->
        </div>
    </div>
</div>

<style>
.badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 50px;
}

.badge-success {
    background-color: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.badge-warning {
    background-color: rgba(255, 217, 61, 0.1);
    color: #856404;
}

.badge-danger {
    background-color: rgba(255, 107, 107, 0.1);
    color: #721c24;
}

.badge-info {
    background-color: rgba(77, 150, 255, 0.1);
    color: #004085;
}

.badge-primary {
    background-color: rgba(45, 149, 150, 0.1);
    color: #265073;
}

.alert {
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>

<script>
// Filter orders by status
document.getElementById('statusFilter').addEventListener('change', function() {
    const status = this.value;
    const rows = document.querySelectorAll('#ordersTable tbody tr');

    rows.forEach(row => {
        if (status === '' || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Search orders
document.getElementById('searchOrders').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#ordersTable tbody tr');

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// View order details
document.querySelectorAll('.view-order').forEach(button => {
    button.addEventListener('click', function() {
        const orderId = this.getAttribute('data-order-id');
        viewOrderDetails(orderId);
    });
});

function viewOrderDetails(orderId) {
    // Show loading
    document.getElementById('orderDetailsContent').innerHTML = `
            <div style="text-align: center; padding: 20px;">
                <i class="fas fa-spinner fa-spin" style="font-size: 2rem;"></i>
                <p>Loading order details...</p>
            </div>
        `;

    // Show modal
    document.getElementById('orderDetailsModal').style.display = 'flex';

    // Fetch order details via AJAX
    fetch('get_admin_order_details.php?order_id=' + orderId)
        .then(response => response.text())
        .then(data => {
            document.getElementById('orderDetailsContent').innerHTML = data;
        })
        .catch(error => {
            document.getElementById('orderDetailsContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        Error loading order details. Please try again.
                    </div>
                `;
        });
}

function closeModal() {
    document.getElementById('orderDetailsModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('orderDetailsModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>