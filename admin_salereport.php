<?php
include('connection.php'); 

// Default date range (last 30 days)
$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-30 days'));

// Get filter parameters
if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
    $start_date = $_GET['start_date'];
}
if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
    $end_date = $_GET['end_date'];
}

// Get sales summary
$sales_summary_query = "
    SELECT 
        COUNT(DISTINCT om.ordermaster_id) as total_orders,
        COUNT(DISTINCT om.customer_id) as total_customers,
        SUM(om.total_amount) as total_revenue,
        AVG(om.total_amount) as avg_order_value,
        SUM(o.quantity) as total_items_sold
    FROM tblordermaster om
    JOIN tblorder o ON om.ordermaster_id = o.ordermaster_id
    WHERE om.order_date BETWEEN '$start_date' AND '$end_date'
    AND om.order_status != 'Cancelled'
";

$sales_summary_result = mysqli_query($conn, $sales_summary_query);
$sales_summary = mysqli_fetch_assoc($sales_summary_result);

// Get sales by status
$sales_by_status_query = "
    SELECT 
        order_status,
        COUNT(*) as order_count,
        SUM(total_amount) as total_amount
    FROM tblordermaster 
    WHERE order_date BETWEEN '$start_date' AND '$end_date'
    GROUP BY order_status
    ORDER BY order_count DESC
";

$sales_by_status_result = mysqli_query($conn, $sales_by_status_query);
$sales_by_status = [];
while ($row = mysqli_fetch_assoc($sales_by_status_result)) {
    $sales_by_status[] = $row;
}

// Get top selling products
$top_products_query = "
    SELECT 
        p.productname,
        ps.size,
        b.brandname,
        SUM(o.quantity) as total_quantity,
        SUM(o.total_price) as total_revenue
    FROM tblorder o
    JOIN tblproductsize ps ON o.productsizeid = ps.productsizeid
    JOIN tblproduct p ON ps.productid = p.productid
    JOIN tblbrand b ON p.brand_id = b.brand_id
    JOIN tblordermaster om ON o.ordermaster_id = om.ordermaster_id
    WHERE om.order_date BETWEEN '$start_date' AND '$end_date'
    AND om.order_status != 'Cancelled'
    GROUP BY p.productid, ps.size
    ORDER BY total_quantity DESC
    LIMIT 10
";

$top_products_result = mysqli_query($conn, $top_products_query);
$top_products = [];
while ($row = mysqli_fetch_assoc($top_products_result)) {
    $top_products[] = $row;
}

// Get daily sales data for chart
$daily_sales_query = "
    SELECT 
        order_date,
        COUNT(*) as order_count,
        SUM(total_amount) as daily_revenue
    FROM tblordermaster 
    WHERE order_date BETWEEN '$start_date' AND '$end_date'
    AND order_status != 'Cancelled'
    GROUP BY order_date
    ORDER BY order_date
";

$daily_sales_result = mysqli_query($conn, $daily_sales_query);
$daily_sales = [];
$daily_labels = [];
$daily_revenue_data = [];
$daily_orders_data = [];

while ($row = mysqli_fetch_assoc($daily_sales_result)) {
    $daily_sales[] = $row;
    $daily_labels[] = date('M j', strtotime($row['order_date']));
    $daily_revenue_data[] = $row['daily_revenue'];
    $daily_orders_data[] = $row['order_count'];
}

// Get sales by payment method
$payment_method_query = "
    SELECT 
        p.payment_method,
        COUNT(DISTINCT om.ordermaster_id) as order_count,
        SUM(om.total_amount) as total_amount
    FROM tblordermaster om
    JOIN tblpayment p ON om.ordermaster_id = p.ordermaster_id
    WHERE om.order_date BETWEEN '$start_date' AND '$end_date'
    AND om.order_status != 'Cancelled'
    GROUP BY p.payment_method
    ORDER BY total_amount DESC
";

$payment_method_result = mysqli_query($conn, $payment_method_query);
$payment_methods = [];
$payment_labels = [];
$payment_data = [];
$payment_colors = ['#2D9596', '#9AD0C2', '#265073', '#ECF4D6', '#FFD93D'];

while ($row = mysqli_fetch_assoc($payment_method_result)) {
    $payment_methods[] = $row;
    $payment_labels[] = ucwords(str_replace('_', ' ', $row['payment_method']));
    $payment_data[] = $row['total_amount'];
}

// Get sales by category for chart
$category_sales_query = "
    SELECT 
        c.categoryname,
        SUM(o.total_price) as total_revenue,
        SUM(o.quantity) as total_quantity
    FROM tblorder o
    JOIN tblproductsize ps ON o.productsizeid = ps.productsizeid
    JOIN tblproduct p ON ps.productid = p.productid
    JOIN tblcategory c ON p.category_id = c.category_id
    JOIN tblordermaster om ON o.ordermaster_id = om.ordermaster_id
    WHERE om.order_date BETWEEN '$start_date' AND '$end_date'
    AND om.order_status != 'Cancelled'
    GROUP BY c.category_id
    ORDER BY total_revenue DESC
    LIMIT 8
";

$category_sales_result = mysqli_query($conn, $category_sales_query);
$category_labels = [];
$category_revenue_data = [];
$category_quantity_data = [];
$category_colors = ['#2D9596', '#9AD0C2', '#265073', '#ECF4D6', '#FFD93D', '#FF6B6B', '#4D96FF', '#A459D1'];

while ($row = mysqli_fetch_assoc($category_sales_result)) {
    $category_labels[] = $row['categoryname'];
    $category_revenue_data[] = $row['total_revenue'];
    $category_quantity_data[] = $row['total_quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report - PetShop Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    .sales-report-container {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .filter-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .filter-form {
        display: flex;
        gap: 15px;
        align-items: end;
        flex-wrap: wrap;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 5px;
        color: #495057;
    }

    .form-control {
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 14px;
    }

    .btn {
        padding: 8px 16px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-primary {
        background: #2D9596;
        color: white;
    }

    .btn-primary:hover {
        background: #265073;
    }

    .btn-outline {
        background: transparent;
        border: 1px solid #2D9596;
        color: #2D9596;
    }

    .btn-outline:hover {
        background: #2D9596;
        color: white;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        text-align: center;
        border-left: 4px solid #2D9596;
    }

    .stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #2D9596;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #6c757d;
        font-weight: 500;
    }

    .chart-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .chart-wrapper {
        position: relative;
        height: 300px;
        width: 100%;
    }

    .table-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        background: #f8f9fa;
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: #495057;
        border-bottom: 2px solid #dee2e6;
    }

    .table td {
        padding: 12px;
        border-bottom: 1px solid #dee2e6;
    }

    .table tbody tr:hover {
        background: #f8f9fa;
    }

    .badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }

    .badge-info {
        background: #d1ecf1;
        color: #0c5460;
    }

    .badge-secondary {
        background: #e2e3e5;
        color: #383d41;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #2D9596;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
    }

    .export-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .summary-card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .summary-card h4 {
        color: #495057;
        margin-bottom: 15px;
        font-size: 16px;
    }

    .progress-bar {
        background: #e9ecef;
        border-radius: 10px;
        height: 8px;
        margin: 10px 0;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: #2D9596;
        border-radius: 10px;
    }

    .status-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f1f1;
    }

    .status-item:last-child {
        border-bottom: none;
    }

    .date-range-info {
        background: #e7f3ff;
        padding: 10px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border-left: 4px solid #2D9596;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    @media (max-width: 768px) {
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .form-group {
            width: 100%;
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }

        .charts-grid {
            grid-template-columns: 1fr;
        }

        .chart-wrapper {
            height: 250px;
        }
    }
    </style>
</head>

<body>
    <div class="sales-report-container">
        <div class="page-header">
            <h1>Sales Report</h1>
            <div class="breadcrumb">
                <a href="adminhome.php">Dashboard</a> / <span>Sales Report</span>
            </div>
        </div>

        <!-- Date Range Filter -->
        <div class="filter-section">
            <form method="GET" class="filter-form">
                <input type="hidden" name="page" value="salereport">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" class="form-control"
                        value="<?php echo $start_date; ?>">
                </div>
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" class="form-control"
                        value="<?php echo $end_date; ?>">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                    <button type="button" class="btn btn-outline" onclick="resetDates()">Reset</button>
                </div>
            </form>
        </div>

        <div class="date-range-info">
            <strong>Report Period:</strong> <?php echo date('F j, Y', strtotime($start_date)); ?> to
            <?php echo date('F j, Y', strtotime($end_date)); ?>
        </div>

        <!-- Export Buttons -->
        <div class="export-buttons">
            <button class="btn btn-primary" onclick="exportToPDF()">
                <i class="fas fa-file-pdf"></i> Export PDF
            </button>
            <button class="btn btn-outline" onclick="exportToExcel()">
                <i class="fas fa-file-excel"></i> Export Excel
            </button>
        </div>

        <!-- Key Metrics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $sales_summary['total_orders'] ?? 0; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">₹<?php echo number_format($sales_summary['total_revenue'] ?? 0, 2); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $sales_summary['total_customers'] ?? 0; ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">₹<?php echo number_format($sales_summary['avg_order_value'] ?? 0, 2); ?></div>
                <div class="stat-label">Average Order Value</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $sales_summary['total_items_sold'] ?? 0; ?></div>
                <div class="stat-label">Items Sold</div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-grid">
            <!-- Sales Trend Chart -->
            <div class="chart-container">
                <h3 class="section-title">Sales Trend</h3>
                <div class="chart-wrapper">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>

            <!-- Payment Methods Chart -->
            <div class="chart-container">
                <h3 class="section-title">Revenue by Payment Method</h3>
                <div class="chart-wrapper">
                    <canvas id="paymentMethodChart"></canvas>
                </div>
            </div>

            <!-- Category Sales Chart -->
            <div class="chart-container">
                <h3 class="section-title">Revenue by Category</h3>
                <div class="chart-wrapper">
                    <canvas id="categorySalesChart"></canvas>
                </div>
            </div>

            <!-- Order Status Chart -->
            <div class="chart-container">
                <h3 class="section-title">Orders by Status</h3>
                <div class="chart-wrapper">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="table-container">
            <h3 class="section-title">Top Selling Products</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Brand</th>
                            <th>Size</th>
                            <th>Quantity Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($top_products)): ?>
                        <?php foreach ($top_products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['productname']); ?></td>
                            <td><?php echo htmlspecialchars($product['brandname']); ?></td>
                            <td><?php echo htmlspecialchars($product['size']); ?></td>
                            <td><?php echo $product['total_quantity']; ?></td>
                            <td>₹<?php echo number_format($product['total_revenue'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No sales data available for the selected period.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Detailed Sales Data -->
        <div class="table-container">
            <h3 class="section-title">Daily Sales Summary</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Orders</th>
                            <th>Revenue</th>
                            <th>Average Order Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($daily_sales)): ?>
                        <?php foreach ($daily_sales as $daily): ?>
                        <tr>
                            <td><?php echo date('M j, Y', strtotime($daily['order_date'])); ?></td>
                            <td><?php echo $daily['order_count']; ?></td>
                            <td>₹<?php echo number_format($daily['daily_revenue'], 2); ?></td>
                            <td>₹<?php echo number_format($daily['daily_revenue'] / $daily['order_count'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No sales data available for the selected period.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function resetDates() {
        const endDate = new Date().toISOString().split('T')[0];
        const startDate = new Date();
        startDate.setDate(startDate.getDate() - 30);
        document.getElementById('start_date').value = startDate.toISOString().split('T')[0];
        document.getElementById('end_date').value = endDate;
    }

    function exportToPDF() {
        alert('PDF export functionality would be implemented here');
    }

    function exportToExcel() {
        alert('Excel export functionality would be implemented here');
    }

    // Set maximum date for end date to today
    document.getElementById('end_date').max = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').max = new Date().toISOString().split('T')[0];

    // Initialize Charts
    document.addEventListener('DOMContentLoaded', function() {
        // Sales Trend Chart
        const salesTrendCtx = document.getElementById('salesTrendChart').getContext('2d');
        const salesTrendChart = new Chart(salesTrendCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($daily_labels); ?>,
                datasets: [{
                    label: 'Daily Revenue (₹)',
                    data: <?php echo json_encode($daily_revenue_data); ?>,
                    borderColor: '#2D9596',
                    backgroundColor: 'rgba(45, 149, 150, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Orders Count',
                    data: <?php echo json_encode($daily_orders_data); ?>,
                    borderColor: '#FFD93D',
                    backgroundColor: 'rgba(255, 217, 61, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Revenue (₹)'
                        }
                    },
                    y1: {
                        position: 'right',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Orders Count'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });

        // Payment Method Chart
        const paymentMethodCtx = document.getElementById('paymentMethodChart').getContext('2d');
        const paymentMethodChart = new Chart(paymentMethodCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($payment_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($payment_data); ?>,
                    backgroundColor: <?php echo json_encode($payment_colors); ?>,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ₹${value.toLocaleString()} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        // Category Sales Chart
        const categorySalesCtx = document.getElementById('categorySalesChart').getContext('2d');
        const categorySalesChart = new Chart(categorySalesCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($category_labels); ?>,
                datasets: [{
                    label: 'Revenue (₹)',
                    data: <?php echo json_encode($category_revenue_data); ?>,
                    backgroundColor: <?php echo json_encode($category_colors); ?>,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Revenue (₹)'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Order Status Chart
        const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
        const orderStatusChart = new Chart(orderStatusCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_column($sales_by_status, 'order_status')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($sales_by_status, 'order_count')); ?>,
                    backgroundColor: ['#28a745', '#ffc107', '#17a2b8', '#6c757d', '#dc3545'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
    </script>
</body>

</html>