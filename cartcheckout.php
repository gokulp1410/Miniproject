<?php
session_start();
include('connection.php');

// Check if user is logged in
if (!isset($_SESSION['login_id'])) {
    header("Location: login.php");
    exit();
}

 $login_id = $_SESSION['login_id'];
 $customer_id = $_SESSION['customer_id'];

// Fetch customer details
 $customer_query = "SELECT * FROM customer WHERE login_id = $login_id";
 $customer_result = mysqli_query($conn, $customer_query);
 $customer = mysqli_fetch_assoc($customer_result);

// Fetch cart items
 $cart_query = "SELECT c.*, ps.price, ps.size, p.productname, p.image, br.brandname 
               FROM tbl_cart c 
               JOIN tblproductsize ps ON c.productsizeid = ps.productsizeid
               JOIN tblproduct p ON ps.productid = p.productid
               JOIN tblbrand br ON p.brand_id = br.brand_id
               WHERE c.customer_id = $customer_id";
 $cart_result = mysqli_query($conn, $cart_query);

// Calculate total
 $total_amount = 0;
 $cart_items = [];
while ($item = mysqli_fetch_assoc($cart_result)) {
    $item_total = $item['price'] * $item['quantity'];
    $total_amount += $item_total;
    $cart_items[] = $item;
}

// Fetch addresses
 $address_query = "SELECT * FROM tbladdress WHERE customer_id = $customer_id";
 $address_result = mysqli_query($conn, $address_query);
 $addresses = [];
while ($address = mysqli_fetch_assoc($address_result)) {
    $addresses[] = $address;
}

// Process new address addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_address'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $house_name = mysqli_real_escape_string($conn, $_POST['house_name']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $place = mysqli_real_escape_string($conn, $_POST['place']);
    $landmark = mysqli_real_escape_string($conn, $_POST['landmark']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $order_note = mysqli_real_escape_string($conn, $_POST['order_note']);
    
    // Server-side validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $errors[] = "Name can only contain letters and spaces";
    }
    
    if (empty($phone_number)) {
        $errors[] = "Phone number is required";
    } elseif (!preg_match("/^[6-9]\d{9}$/", $phone_number)) {
        $errors[] = "Enter a valid 10-digit Indian mobile number";
    }
    
    if (empty($house_name)) {
        $errors[] = "House name is required";
    }
    
    if (empty($place)) {
        $errors[] = "Place is required";
    }
    
    if (empty($district)) {
        $errors[] = "District is required";
    }
    
    if (empty($pincode)) {
        $errors[] = "Pincode is required";
    } elseif (!preg_match("/^\d{6}$/", $pincode)) {
        $errors[] = "Enter a valid 6-digit Indian pincode";
    }
    
    if (empty($errors)) {
        $insert_address_query = "INSERT INTO tbladdress (customer_id, name, house_name, phone_number, place, landmark, district, pincode, order_note) 
                                 VALUES ($customer_id, '$name', '$house_name', '$phone_number', '$place', '$landmark', '$district', '$pincode', '$order_note')";
        
        if (mysqli_query($conn, $insert_address_query)) {
            // Refresh addresses after adding new one
            header("Location: cartcheckout.php");
            exit();
        } else {
            $address_error = "Error adding address: " . mysqli_error($conn);
        }
    } else {
        $address_error = implode("<br>", $errors);
    }
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $address_id = $_POST['address_id'];
    $payment_method = $_POST['payment_method'];
    
    // Create order master
    $order_date = date('Y-m-d');
    $order_status = "Pending";
    
    // Calculate shipping and tax - USE CONSISTENT VALUES
    $shipping = 25.00; // Changed from 5.00 to 25.00 to match order_confirmation.php
    $tax = $total_amount * 0.1;
    $final_total = $total_amount + $shipping + $tax;
    
    // Store calculated values in session for order confirmation
    $_SESSION['calculated_shipping'] = $shipping;
    $_SESSION['calculated_tax'] = $tax;
    $_SESSION['calculated_subtotal'] = $total_amount;
    
    $ordermaster_query = "INSERT INTO tblordermaster (customer_id, address_id, order_date, total_amount, order_status) 
                          VALUES ($customer_id, $address_id, '$order_date', $final_total, '$order_status')";
    
    if (mysqli_query($conn, $ordermaster_query)) {
        $ordermaster_id = mysqli_insert_id($conn);
        
        // Create order items
        foreach ($cart_items as $item) {
            $productsizeid = $item['productsizeid'];
            $quantity = $item['quantity'];
            $total_price = $item['price'] * $quantity;
            
            $order_query = "INSERT INTO tblorder (productsizeid, ordermaster_id, quantity, total_price) 
                            VALUES ($productsizeid, $ordermaster_id, $quantity, $total_price)";
            mysqli_query($conn, $order_query);
        }
        
        // Create payment record
        $payment_date = date('Y-m-d');
        $payment_status = ($payment_method == 'cash_on_delivery') ? 'Pending' : 'Completed';
        
        $payment_query = "INSERT INTO tblpayment (ordermaster_id, payment_date, payment_method, payment_status) 
                          VALUES ($ordermaster_id, '$payment_date', '$payment_method', '$payment_status')";
        mysqli_query($conn, $payment_query);
        
        // Clear cart
        $clear_cart_query = "DELETE FROM tbl_cart WHERE customer_id = $customer_id";
        mysqli_query($conn, $clear_cart_query);
        
        // Store order details in session for confirmation page
        $_SESSION['last_order_id'] = $ordermaster_id;
        $_SESSION['last_order_total'] = $final_total;
        $_SESSION['last_payment_method'] = $payment_method;
        $_SESSION['last_payment_status'] = $payment_status;
        
        // Redirect to order confirmation page
        header("Location: order_confirmation.php");
        exit();
    } else {
        $order_error = "Error creating order: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>PET PARADISE - Checkout</title>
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

    .checkout-container {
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

    .address-card {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .address-card:hover,
    .address-card.selected {
        border-color: var(--primary);
        background-color: rgba(122, 183, 48, 0.05);
    }

    .address-card.selected {
        border-width: 2px;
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

    .payment-option {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .payment-option:hover,
    .payment-option.selected {
        border-color: var(--primary);
        background-color: rgba(122, 183, 48, 0.05);
    }

    .payment-option.selected {
        border-width: 2px;
    }

    .payment-details {
        display: none;
        margin-top: 15px;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .card-input {
        margin-bottom: 15px;
    }

    .qr-code {
        text-align: center;
        padding: 20px;
    }

    .qr-code img {
        max-width: 200px;
        margin-bottom: 15px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .summary-total {
        font-weight: 700;
        font-size: 1.2rem;
        border-top: 2px solid var(--primary);
        padding-top: 10px;
        margin-top: 10px;
    }

    .address-form {
        display: none;
        margin-top: 20px;
        padding: 20px;
        background-color: #f8f9fa;
        border-radius: 8px;
        border: 1px dashed #dee2e6;
    }

    .form-label {
        font-weight: 500;
    }

    .btn-toggle-address {
        margin-bottom: 20px;
    }

    .alert-error {
        color: #dc3545;
        padding: 10px;
        border-radius: 5px;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        margin-bottom: 15px;
    }

    /* Validation styles */
    .form-control.is-valid {
        border-color: #28a745;
        padding-right: calc(1.5em + 0.75rem);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
        padding-right: calc(1.5em + 0.75rem);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23dc3545' viewBox='0 0 12 12'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }

    .text-muted {
        font-size: 0.8rem;
        color: #6c757d;
    }
    </style>
</head>

<body>
    <!-- Topbar Start -->

    <!-- Navbar Start -->
    <?php include('usernav.php'); ?>
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5">
        <div class="container page-header-content">
            <div class="border-start border-5 border-light ps-4 mb-4" style="max-width: 600px;">
                <h6 class="text-light text-uppercase">Secure Checkout</h6>
                <h1 class="display-5 text-uppercase text-white mb-0">Complete Your Purchase</h1>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="cust_home.php" class="text-light">Home</a></li>
                    <li class="breadcrumb-item"><a href="cart.php" class="text-light">Cart</a></li>
                    <li class="breadcrumb-item active text-warning" aria-current="page">Checkout</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Checkout Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <?php if (isset($order_error)): ?>
            <div class="alert-error mb-4"><?php echo $order_error; ?></div>
            <?php endif; ?>

            <!-- Main checkout form -->
            <form method="POST" action="cartcheckout.php" id="checkoutForm" novalidate>
                <div class="row">
                    <!-- Delivery Address & Payment Options -->
                    <div class="col-lg-8">
                        <!-- Delivery Address Section -->
                        <div class="checkout-container mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="section-title mb-0">Delivery Address</h3>
                                <button type="button" class="btn btn-outline-primary btn-toggle-address"
                                    onclick="toggleAddressForm()">
                                    <i class="bi bi-plus-circle me-2"></i>Add New Address
                                </button>
                            </div>

                            <!-- New Address Form -->
                            <div class="address-form" id="newAddressForm">
                                <h4 class="mb-4">Add New Address</h4>
                                <?php if (isset($address_error)): ?>
                                <div class="alert alert-danger"><?php echo $address_error; ?></div>
                                <?php endif; ?>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Full Name *</label>
                                            <input type="text" class="form-control" id="name" name="name">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="phone_number" class="form-label">Phone Number *</label>
                                            <input type="tel" class="form-control" id="phone_number"
                                                name="phone_number">
                                            <div class="invalid-feedback"></div>
                                            <small class="text-muted">Enter 10-digit mobile number</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="house_name" class="form-label">House/Flat No. & Building Name *</label>
                                    <input type="text" class="form-control" id="house_name" name="house_name">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="place" class="form-label">Area/Locality *</label>
                                            <input type="text" class="form-control" id="place" name="place">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="landmark" class="form-label">Landmark</label>
                                            <input type="text" class="form-control" id="landmark" name="landmark">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="district" class="form-label">City/District *</label>
                                            <input type="text" class="form-control" id="district" name="district">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="pincode" class="form-label">Pincode *</label>
                                            <input type="text" class="form-control" id="pincode" name="pincode">
                                            <div class="invalid-feedback"></div>
                                            <small class="text-muted">Enter 6-digit Indian pincode</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="order_note" class="form-label">Delivery Instructions (Optional)</label>
                                    <textarea class="form-control" id="order_note" name="order_note"
                                        rows="2"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" name="add_address" class="btn btn-primary">Save
                                        Address</button>
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="toggleAddressForm()">Cancel</button>
                                </div>
                            </div>

                            <?php if (count($addresses) > 0): ?>
                            <?php foreach ($addresses as $index => $address): ?>
                            <div class="address-card"
                                onclick="selectAddress(this, <?php echo $address['address_id']; ?>)">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="address_id"
                                        id="address<?php echo $address['address_id']; ?>"
                                        value="<?php echo $address['address_id']; ?>"
                                        <?php echo $index === 0 ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-bold"
                                        for="address<?php echo $address['address_id']; ?>">
                                        <?php echo $address['name']; ?>
                                    </label>
                                </div>
                                <p class="mb-1"><?php echo $address['house_name']; ?></p>
                                <p class="mb-1"><?php echo $address['place'] . ', ' . $address['district']; ?></p>
                                <p class="mb-1"><?php echo $address['landmark']; ?></p>
                                <p class="mb-0">Pincode: <?php echo $address['pincode']; ?></p>
                                <p class="mb-0">Phone: <?php echo $address['phone_number']; ?></p>
                                <?php if (!empty($address['order_note'])): ?>
                                <p class="mb-0 mt-2"><strong>Note:</strong> <?php echo $address['order_note']; ?></p>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                You don't have any saved addresses. Please add a delivery address to continue.
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Payment Options Section -->
                        <div class="checkout-container">
                            <h3 class="section-title">Payment Options</h3>

                            <!-- Credit/Debit Card -->
                            <div class="payment-option" onclick="selectPayment(this, 'card')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="paymentCard"
                                        value="card" checked>
                                    <label class="form-check-label fw-bold" for="paymentCard">
                                        <i class="bi bi-credit-card me-2"></i>Credit/Debit Card
                                    </label>
                                </div>

                                <div class="payment-details" id="cardDetails">
                                    <div class="card-input">
                                        <label for="cardNumber" class="form-label">Card Number</label>
                                        <input type="text" class="form-control" id="cardNumber"
                                            placeholder="1234 5678 9012 3456">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card-input">
                                                <label for="expiryDate" class="form-label">Expiry Date</label>
                                                <input type="text" class="form-control" id="expiryDate"
                                                    placeholder="MM/YY">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card-input">
                                                <label for="cvv" class="form-label">CVV</label>
                                                <input type="text" class="form-control" id="cvv" placeholder="123">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-input">
                                        <label for="cardName" class="form-label">Name on Card</label>
                                        <input type="text" class="form-control" id="cardName" placeholder="John Doe">
                                    </div>
                                </div>
                            </div>

                            <!-- UPI -->
                            <div class="payment-option" onclick="selectPayment(this, 'upi')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="paymentUpi"
                                        value="upi">
                                    <label class="form-check-label fw-bold" for="paymentUpi">
                                        <i class="bi bi-phone me-2"></i>UPI
                                    </label>
                                </div>

                                <div class="payment-details" id="upiDetails">
                                    <div class="qr-code">
                                        <p>Scan the QR code below to complete your payment</p>
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=yourupioid@ybl&pn=PetParadise&am=<?php echo $total_amount; ?>&cu=INR"
                                            alt="UPI QR Code">
                                        <p class="mt-2">Or use UPI ID: <strong>yourupioid@ybl</strong></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Cash on Delivery -->
                            <div class="payment-option" onclick="selectPayment(this, 'cash_on_delivery')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="paymentCod"
                                        value="cash_on_delivery">
                                    <label class="form-check-label fw-bold" for="paymentCod">
                                        <i class="bi bi-cash-coin me-2"></i>Cash on Delivery
                                    </label>
                                </div>

                                <div class="payment-details" id="codDetails">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle me-2"></i>
                                        You will pay in cash when your order is delivered.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="col-lg-4">
                        <div class="checkout-container sticky-top" style="top: 20px;">
                            <h3 class="section-title">Order Summary</h3>

                            <?php foreach ($cart_items as $item): ?>
                            <div class="product-item">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['productname']; ?>"
                                    class="product-img">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1"><?php echo $item['productname']; ?></h6>
                                    <p class="mb-1 small"><?php echo $item['brandname']; ?> -
                                        <?php echo $item['size']; ?></p>
                                    <p class="mb-0">Qty: <?php echo $item['quantity']; ?> ×
                                        ₹<?php echo $item['price']; ?></p>
                                </div>
                                <div class="fw-bold">
                                    ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                            </div>
                            <?php endforeach; ?>

                            <div class="summary-item">
                                <span>Subtotal</span>
                                <span>₹<?php echo number_format($total_amount, 2); ?></span>
                            </div>
                            <div class="summary-item">
                                <span>Shipping</span>
                                <span>₹25.00</span> <!-- Changed from $5.00 to $25.00 -->
                            </div>
                            <div class="summary-item">
                                <span>Tax</span>
                                <span>₹<?php echo number_format($total_amount * 0.1, 2); ?></span>
                            </div>
                            <div class="summary-item summary-total">
                                <span>Total</span>
                                <span>₹<?php echo number_format($total_amount + 25 + ($total_amount * 0.1), 2); ?></span>
                                <!-- Updated calculation -->
                            </div>

                            <button type="submit" name="place_order" class="btn btn-primary w-100 py-3 mt-3"
                                id="placeOrderBtn">
                                Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Checkout End -->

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
    // Select address card
    function selectAddress(element, addressId) {
        document.querySelectorAll('.address-card').forEach(card => {
            card.classList.remove('selected');
        });
        element.classList.add('selected');
        document.querySelector(`input[value="${addressId}"]`).checked = true;
    }

    // Select payment method
    function selectPayment(element, method) {
        // Update UI
        document.querySelectorAll('.payment-option').forEach(option => {
            option.classList.remove('selected');
        });
        element.classList.add('selected');

        // Check the radio button
        document.querySelector(`#payment${method.charAt(0).toUpperCase() + method.slice(1)}`).checked = true;

        // Hide all payment details
        document.querySelectorAll('.payment-details').forEach(detail => {
            detail.style.display = 'none';
        });

        // Show selected payment details
        if (method === 'card') {
            document.getElementById('cardDetails').style.display = 'block';
        } else if (method === 'upi') {
            document.getElementById('upiDetails').style.display = 'block';
        } else if (method === 'cash_on_delivery') {
            document.getElementById('codDetails').style.display = 'block';
        }
    }

    // Toggle address form visibility
    function toggleAddressForm() {
        const form = document.getElementById('newAddressForm');
        const isVisible = form.style.display === 'block';

        // Toggle form visibility
        form.style.display = isVisible ? 'none' : 'block';

        // Clear validation errors when toggling
        if (isVisible) {
            clearValidationErrors();
        } else {
            // When showing the form, uncheck all existing addresses
            document.querySelectorAll('input[name="address_id"]').forEach(input => {
                input.checked = false;
            });
            document.querySelectorAll('.address-card').forEach(card => {
                card.classList.remove('selected');
            });
        }
    }

    // Validate form before submission
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        let isValid = true;

        // Check if address form is visible
        const addressForm = document.getElementById('newAddressForm');
        const isAddressFormVisible = addressForm.style.display === 'block';

        if (isAddressFormVisible) {
            // Validate address form fields
            const name = document.getElementById('name');
            const phone = document.getElementById('phone_number');
            const houseName = document.getElementById('house_name');
            const place = document.getElementById('place');
            const district = document.getElementById('district');
            const pincode = document.getElementById('pincode');

            isValid = validateField(name, validateName) && isValid;
            isValid = validateField(phone, validatePhone) && isValid;
            isValid = validateField(houseName, validateNotEmpty) && isValid;
            isValid = validateField(place, validateNotEmpty) && isValid;
            isValid = validateField(district, validateNotEmpty) && isValid;
            isValid = validateField(pincode, validatePincode) && isValid;
        } else {
            // Check if an existing address is selected
            const addressSelected = document.querySelector('input[name="address_id"]:checked');
            if (!addressSelected) {
                e.preventDefault();
                alert('Please select a delivery address');
                return false;
            }
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        // Select first address by default if available
        const firstAddress = document.querySelector('.address-card');
        if (firstAddress) {
            firstAddress.classList.add('selected');
        }

        // Show card details by default
        document.getElementById('cardDetails').style.display = 'block';
        document.querySelector('.payment-option').classList.add('selected');

        // If no addresses, show the form by default
        if (document.querySelectorAll('.address-card').length === 0) {
            toggleAddressForm();
        }

        // Set up real-time validation for address form
        setupAddressFormValidation();
    });

    // Set up validation for address form
    function setupAddressFormValidation() {
        const name = document.getElementById('name');
        const phone = document.getElementById('phone_number');
        const houseName = document.getElementById('house_name');
        const place = document.getElementById('place');
        const district = document.getElementById('district');
        const pincode = document.getElementById('pincode');

        // Real-time validation for phone number (Indian format)
        phone.addEventListener('input', function() {
            // Remove non-digit characters
            this.value = this.value.replace(/\D/g, '');

            // Limit to 10 digits
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }

            validateField(this, validatePhone);
        });

        // Real-time validation for pincode (Indian format)
        pincode.addEventListener('input', function() {
            // Remove non-digit characters
            this.value = this.value.replace(/\D/g, '');

            // Limit to 6 digits
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }

            validateField(this, validatePincode);
        });

        // Validation for other fields
        name.addEventListener('blur', function() {
            validateField(this, validateName);
        });

        houseName.addEventListener('blur', function() {
            validateField(this, validateNotEmpty);
        });

        place.addEventListener('blur', function() {
            validateField(this, validateNotEmpty);
        });

        district.addEventListener('blur', function() {
            validateField(this, validateNotEmpty);
        });
    }

    // Validation functions
    function validateField(field, validationFn) {
        const errorMessage = validationFn(field.value);
        const feedbackElement = field.nextElementSibling;

        if (errorMessage) {
            field.classList.add('is-invalid');
            field.classList.remove('is-valid');
            feedbackElement.textContent = errorMessage;
            return false;
        } else {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
            feedbackElement.textContent = '';
            return true;
        }
    }

    function validateName(value) {
        if (!value.trim()) {
            return 'Name is required';
        }
        if (value.trim().length < 3) {
            return 'Name must be at least 3 characters';
        }
        if (!/^[a-zA-Z\s]+$/.test(value)) {
            return 'Name can only contain letters and spaces';
        }
        return '';
    }

    function validatePhone(value) {
        if (!value) {
            return 'Phone number is required';
        }
        if (!/^[6-9]\d{9}$/.test(value)) {
            return 'Enter a valid 10-digit Indian mobile number';
        }
        return '';
    }

    function validateNotEmpty(value) {
        if (!value.trim()) {
            return 'This field is required';
        }
        return '';
    }

    function validatePincode(value) {
        if (!value) {
            return 'Pincode is required';
        }
        if (!/^\d{6}$/.test(value)) {
            return 'Enter a valid 6-digit Indian pincode';
        }
        return '';
    }

    function clearValidationErrors() {
        const form = document.getElementById('newAddressForm');
        const fields = form.querySelectorAll('.form-control');
        fields.forEach(field => {
            field.classList.remove('is-invalid', 'is-valid');
            const feedbackElement = field.nextElementSibling;
            if (feedbackElement && feedbackElement.classList.contains('invalid-feedback')) {
                feedbackElement.textContent = '';
            }
        });
    }
    </script>
</body>

</html>