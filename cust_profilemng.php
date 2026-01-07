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
 $customer_query = "SELECT c.*, l.email FROM customer c 
                   JOIN login l ON c.login_id = l.login_id 
                   WHERE c.customer_id = $customer_id";
 $customer_result = mysqli_query($conn, $customer_query);
 $customer = mysqli_fetch_assoc($customer_result);

// Fetch addresses
 $address_query = "SELECT * FROM tbladdress WHERE customer_id = $customer_id ORDER BY address_id DESC";
 $address_result = mysqli_query($conn, $address_query);
 $addresses = [];
while ($address = mysqli_fetch_assoc($address_result)) {
    $addresses[] = $address;
}

// Process profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact_no = mysqli_real_escape_string($conn, $_POST['contact_no']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Update customer table
    $update_customer_query = "UPDATE customer SET name = '$name', contact_no = '$contact_no' WHERE customer_id = $customer_id";
    
    // Update login table
    $update_login_query = "UPDATE login SET email = '$email' WHERE login_id = $login_id";
    
    if (mysqli_query($conn, $update_customer_query) && mysqli_query($conn, $update_login_query)) {
        $profile_success = "Profile updated successfully!";
        // Refresh customer data
        $customer_result = mysqli_query($conn, $customer_query);
        $customer = mysqli_fetch_assoc($customer_result);
    } else {
        $profile_error = "Error updating profile: " . mysqli_error($conn);
    }
}

// Process password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    $password_query = "SELECT password FROM login WHERE login_id = $login_id";
    $password_result = mysqli_query($conn, $password_query);
    $password_data = mysqli_fetch_assoc($password_result);
    
    if ($password_data['password'] !== $current_password) {
        $password_error = "Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $password_error = "New passwords do not match.";
    } elseif (strlen($new_password) < 6) {
        $password_error = "New password must be at least 6 characters long.";
    } else {
        $update_password_query = "UPDATE login SET password = '$new_password' WHERE login_id = $login_id";
        if (mysqli_query($conn, $update_password_query)) {
            $password_success = "Password changed successfully!";
        } else {
            $password_error = "Error changing password: " . mysqli_error($conn);
        }
    }
}

// Process address addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_address'])) {
    $name = mysqli_real_escape_string($conn, $_POST['address_name']);
    $house_name = mysqli_real_escape_string($conn, $_POST['house_name']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['address_phone']);
    $place = mysqli_real_escape_string($conn, $_POST['place']);
    $landmark = mysqli_real_escape_string($conn, $_POST['landmark']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $order_note = mysqli_real_escape_string($conn, $_POST['order_note']);
    
    $insert_address_query = "INSERT INTO tbladdress (customer_id, name, house_name, phone_number, place, landmark, district, pincode, order_note) 
                             VALUES ($customer_id, '$name', '$house_name', '$phone_number', '$place', '$landmark', '$district', '$pincode', '$order_note')";
    
    if (mysqli_query($conn, $insert_address_query)) {
        $address_success = "Address added successfully!";
        // Refresh addresses
        header("Location: cust_profilemng.php");
        exit();
    } else {
        $address_error = "Error adding address: " . mysqli_error($conn);
    }
}

// Process address deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_address'])) {
    $address_id = intval($_POST['address_id']);
    
    // Check if address belongs to customer
    $check_query = "SELECT * FROM tbladdress WHERE address_id = $address_id AND customer_id = $customer_id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $delete_query = "DELETE FROM tbladdress WHERE address_id = $address_id";
        if (mysqli_query($conn, $delete_query)) {
            $address_success = "Address deleted successfully!";
            // Refresh addresses
            header("Location: cust_profilemng.php");
            exit();
        } else {
            $address_error = "Error deleting address: " . mysqli_error($conn);
        }
    } else {
        $address_error = "Address not found or you don't have permission to delete it.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>PET PARADISE - My Profile</title>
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

    .profile-container {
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

    .profile-sidebar {
        background: var(--light);
        border-radius: 10px;
        padding: 20px;
        height: fit-content;
        position: sticky;
        top: 20px;
    }

    .nav-pills .nav-link {
        color: var(--dark);
        font-weight: 500;
        padding: 12px 20px;
        margin-bottom: 8px;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .nav-pills .nav-link:hover {
        background-color: rgba(122, 183, 48, 0.1);
        color: var(--primary);
    }

    .nav-pills .nav-link.active {
        background-color: var(--primary);
        color: white;
    }

    .nav-pills .nav-link i {
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }

    .form-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .form-control {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 10px 15px;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(122, 183, 48, 0.25);
    }

    .btn-primary {
        background: var(--primary);
        border: none;
        border-radius: 8px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        background: #689c25;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-outline-primary {
        border-color: var(--primary);
        color: var(--primary);
        border-radius: 8px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-outline-primary:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .btn-danger {
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 0.875rem;
        transition: all 0.3s;
    }

    .btn-danger:hover {
        transform: translateY(-2px);
    }

    .address-card {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        transition: all 0.3s;
    }

    .address-card:hover {
        border-color: var(--primary);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .address-card .btn {
        margin-top: 10px;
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

    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: white;
        font-size: 2.5rem;
    }

    .stats-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
        transition: all 0.3s;
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .stats-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 5px;
    }

    .stats-label {
        color: #6c757d;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .tab-pane {
        padding: 20px 0;
    }

    @media (max-width: 768px) {
        .profile-sidebar {
            margin-bottom: 30px;
            position: static;
        }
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
    <!-- Navbar Start -->
    <?php include('usernav.php'); ?>
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5">
        <div class="container page-header-content">
            <div class="border-start border-5 border-light ps-4 mb-4" style="max-width: 600px;">
                <h6 class="text-light text-uppercase">My Account</h6>
                <h1 class="display-5 text-uppercase text-white mb-0">Profile Settings</h1>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="cust_home.php" class="text-light">Home</a></li>
                    <li class="breadcrumb-item active text-warning" aria-current="page">My Profile</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Profile Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3">
                    <div class="profile-sidebar">
                        <div class="profile-header">
                            <div class="profile-avatar">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <h5 class="mb-1"><?php echo $customer['name']; ?></h5>
                            <p class="text-muted mb-0"><?php echo $customer['email']; ?></p>
                        </div>

                        <ul class="nav nav-pills flex-column mb-4">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="pill" href="#profile">
                                    <i class="bi bi-person"></i> Profile Information
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="pill" href="#password">
                                    <i class="bi bi-shield-lock"></i> Change Password
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="pill" href="#addresses">
                                    <i class="bi bi-geo-alt"></i> My Addresses
                                </a>
                            </li>
                        </ul>

                        <!-- Quick Stats -->
                        <div class="stats-card">
                            <div class="stats-number">
                                <?php 
                                // Count total orders
                                $order_count_query = "SELECT COUNT(*) as total_orders FROM tblordermaster WHERE customer_id = $customer_id";
                                $order_count_result = mysqli_query($conn, $order_count_query);
                                $order_count = mysqli_fetch_assoc($order_count_result)['total_orders'];
                                echo $order_count;
                                ?>
                            </div>
                            <div class="stats-label">Total Orders</div>
                        </div>

                        <div class="stats-card">
                            <div class="stats-number"><?php echo count($addresses); ?></div>
                            <div class="stats-label">Saved Addresses</div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9">
                    <div class="profile-container">
                        <div class="tab-content">
                            <!-- Profile Information Tab -->
                            <div class="tab-pane fade show active" id="profile">
                                <h3 class="section-title">Profile Information</h3>

                                <?php if (isset($profile_success)): ?>
                                <div class="alert-success"><?php echo $profile_success; ?></div>
                                <?php endif; ?>

                                <?php if (isset($profile_error)): ?>
                                <div class="alert-error"><?php echo $profile_error; ?></div>
                                <?php endif; ?>

                                <form method="POST" action="cust_profilemng.php">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="name" class="form-label">Full Name</label>
                                                <input type="text" class="form-control" id="name" name="name"
                                                    value="<?php echo $customer['name']; ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="contact_no" class="form-label">Contact Number</label>
                                                <input type="tel" class="form-control" id="contact_no" name="contact_no"
                                                    value="<?php echo $customer['contact_no']; ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="<?php echo $customer['email']; ?>" required>
                                    </div>

                                    <button type="submit" name="update_profile" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-2"></i>Update Profile
                                    </button>
                                </form>
                            </div>

                            <!-- Change Password Tab -->
                            <div class="tab-pane fade" id="password">
                                <h3 class="section-title">Change Password</h3>

                                <?php if (isset($password_success)): ?>
                                <div class="alert-success"><?php echo $password_success; ?></div>
                                <?php endif; ?>

                                <?php if (isset($password_error)): ?>
                                <div class="alert-error"><?php echo $password_error; ?></div>
                                <?php endif; ?>

                                <form method="POST" action="cust_profilemng.php">
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Current Password</label>
                                        <input type="password" class="form-control" id="current_password"
                                            name="current_password" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="new_password" class="form-label">New Password</label>
                                                <input type="password" class="form-control" id="new_password"
                                                    name="new_password" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="confirm_password" class="form-label">Confirm New
                                                    Password</label>
                                                <input type="password" class="form-control" id="confirm_password"
                                                    name="confirm_password" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Password must be at least 6 characters long.
                                    </div>

                                    <button type="submit" name="change_password" class="btn btn-primary">
                                        <i class="bi bi-key me-2"></i>Change Password
                                    </button>
                                </form>
                            </div>

                            <!-- Addresses Tab -->
                            <div class="tab-pane fade" id="addresses">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h3 class="section-title mb-0">My Addresses</h3>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#addAddressModal">
                                        <i class="bi bi-plus-circle me-2"></i>Add New Address
                                    </button>
                                </div>

                                <?php if (isset($address_success)): ?>
                                <div class="alert-success"><?php echo $address_success; ?></div>
                                <?php endif; ?>

                                <?php if (isset($address_error)): ?>
                                <div class="alert-error"><?php echo $address_error; ?></div>
                                <?php endif; ?>

                                <?php if (count($addresses) > 0): ?>
                                <div class="row">
                                    <?php foreach ($addresses as $address): ?>
                                    <div class="col-md-6">
                                        <div class="address-card">
                                            <h6 class="mb-2"><?php echo $address['name']; ?></h6>
                                            <p class="mb-1 small"><?php echo $address['house_name']; ?></p>
                                            <p class="mb-1 small">
                                                <?php echo $address['place'] . ', ' . $address['district']; ?></p>
                                            <p class="mb-1 small"><?php echo $address['landmark']; ?></p>
                                            <p class="mb-1 small">Pincode: <?php echo $address['pincode']; ?></p>
                                            <p class="mb-2 small">Phone: <?php echo $address['phone_number']; ?></p>
                                            <?php if (!empty($address['order_note'])): ?>
                                            <p class="mb-2 small"><strong>Note:</strong>
                                                <?php echo $address['order_note']; ?></p>
                                            <?php endif; ?>

                                            <form method="POST" action="cust_profilemng.php"
                                                onsubmit="return confirm('Are you sure you want to delete this address?')">
                                                <input type="hidden" name="address_id"
                                                    value="<?php echo $address['address_id']; ?>">
                                                <button type="submit" name="delete_address"
                                                    class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash me-1"></i>Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-geo-alt text-muted" style="font-size: 4rem;"></i>
                                    <h4 class="mt-3 text-muted">No Addresses Found</h4>
                                    <p class="text-muted">You haven't added any addresses yet.</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#addAddressModal">
                                        <i class="bi bi-plus-circle me-2"></i>Add Your First Address
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Profile End -->

    <!-- Add Address Modal -->
    <div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAddressModalLabel">Add New Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="cust_profilemng.php" id="addressForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="address_name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="address_name" name="address_name"
                                        required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="address_phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="address_phone" name="address_phone"
                                        required>
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted">Enter 10-digit mobile number</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="house_name" class="form-label">House/Flat No. & Building Name *</label>
                            <input type="text" class="form-control" id="house_name" name="house_name" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="place" class="form-label">Area/Locality *</label>
                                    <input type="text" class="form-control" id="place" name="place" required>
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
                                    <input type="text" class="form-control" id="district" name="district" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pincode" class="form-label">Pincode *</label>
                                    <input type="text" class="form-control" id="pincode" name="pincode" required>
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted">Enter 6-digit Indian pincode</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="order_note" class="form-label">Delivery Instructions (Optional)</label>
                            <textarea class="form-control" id="order_note" name="order_note" rows="2"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="addressForm" name="add_address" class="btn btn-primary">Save
                        Address</button>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Password confirmation validation
        const passwordForm = document.querySelector('form[action="cust_profilemng.php"]');
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('confirm_password');

        if (passwordForm && newPassword && confirmPassword) {
            passwordForm.addEventListener('submit', function(e) {
                if (newPassword.value !== confirmPassword.value) {
                    e.preventDefault();
                    alert('New passwords do not match. Please confirm your new password.');
                    confirmPassword.focus();
                }
            });
        }

        // Clear modal form when closed
        const addressModal = document.getElementById('addAddressModal');
        if (addressModal) {
            addressModal.addEventListener('hidden.bs.modal', function() {
                document.getElementById('addressForm').reset();
                clearValidationErrors();
            });
        }

        // Address form validation
        const addressForm = document.getElementById('addressForm');
        const addressName = document.getElementById('address_name');
        const addressPhone = document.getElementById('address_phone');
        const houseName = document.getElementById('house_name');
        const place = document.getElementById('place');
        const district = document.getElementById('district');
        const pincode = document.getElementById('pincode');

        // Real-time validation for phone number (Indian format)
        addressPhone.addEventListener('input', function() {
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
        addressName.addEventListener('blur', function() {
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

        // Form submission validation
        addressForm.addEventListener('submit', function(e) {
            let isValid = true;

            isValid = validateField(addressName, validateName) && isValid;
            isValid = validateField(addressPhone, validatePhone) && isValid;
            isValid = validateField(houseName, validateNotEmpty) && isValid;
            isValid = validateField(place, validateNotEmpty) && isValid;
            isValid = validateField(district, validateNotEmpty) && isValid;
            isValid = validateField(pincode, validatePincode) && isValid;

            if (!isValid) {
                e.preventDefault();
            }
        });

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
            const fields = [addressName, addressPhone, houseName, place, district, pincode];
            fields.forEach(field => {
                field.classList.remove('is-invalid', 'is-valid');
                const feedbackElement = field.nextElementSibling;
                if (feedbackElement && feedbackElement.classList.contains('invalid-feedback')) {
                    feedbackElement.textContent = '';
                }
            });
        }
    });
    </script>
</body>

</html>