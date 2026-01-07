<?php
include('connection.php');
include('indexheader.php');
session_start();

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Initialize variables
$selected_size_id = 0;
$selected_size = null;
$quantity = 1;
$total_price = 0;
$message = '';

// Fetch product details
$product_query = "SELECT p.*, b.brandname, c.categoryname, pt.petname, sc.subcategoryname 
                  FROM tblproduct p
                  JOIN tblbrand b ON p.brand_id = b.brand_id
                  JOIN tblcategory c ON p.category_id = c.category_id
                  JOIN tblpet pt ON p.pet_id = pt.pet_id
                  JOIN tblsubcategory sc ON p.subcategoryid = sc.subcategoryid
                  WHERE p.productid = $product_id";

$product_result = mysqli_query($conn, $product_query);
$product = mysqli_fetch_assoc($product_result);

// Fetch available sizes
$sizes_query = "SELECT * FROM tblproductsize WHERE productid = $product_id AND stock > 0";
$sizes_result = mysqli_query($conn, $sizes_query);
$sizes = [];
while ($size = mysqli_fetch_assoc($sizes_result)) {
    $sizes[] = $size;
}

// Fetch product reviews and ratings
$reviews_query = "SELECT r.*, c.name as customer_name 
                  FROM tblreviews r 
                  JOIN customer c ON r.customer_id = c.customer_id 
                  WHERE r.product_id = $product_id 
                  ORDER BY r.review_date DESC";
$reviews_result = mysqli_query($conn, $reviews_query);
$reviews = [];
$total_rating = 0;
$review_count = 0;
$rating_distribution = [0, 0, 0, 0, 0]; // For 1-5 stars

while ($review = mysqli_fetch_assoc($reviews_result)) {
    $reviews[] = $review;
    $total_rating += $review['rating'];
    $review_count++;
    if ($review['rating'] >= 1 && $review['rating'] <= 5) {
        $rating_distribution[$review['rating'] - 1]++;
    }
}

// Calculate average rating
$average_rating = $review_count > 0 ? round($total_rating / $review_count, 1) : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selected_size_id = isset($_POST['size_id']) ? intval($_POST['size_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Find the selected size for display
    foreach ($sizes as $size) {
        if ($size['productsizeid'] == $selected_size_id) {
            $selected_size = $size;
            $total_price = $size['price'] * $quantity;
            break;
        }
    }

    // Handle add to cart specifically
    if (isset($_POST['add_to_cart'])) {
        $customer_id = isset($_SESSION['customer_id']) ? intval($_SESSION['customer_id']) : 0;

        if ($customer_id == 0) {
            $message = "Please login to add items to cart";
        } elseif ($selected_size_id == 0) {
            $message = "Please select a size";
        } else {
            // Check if the item already exists in cart
            $check_cart_query = "SELECT * FROM tbl_cart 
                                WHERE customer_id = $customer_id 
                                AND productsizeid = $selected_size_id";
            $check_cart_result = mysqli_query($conn, $check_cart_query);

            if (mysqli_num_rows($check_cart_result) > 0) {
                // Update existing cart item
                $update_cart_query = "UPDATE tbl_cart 
                                    SET quantity = quantity + $quantity 
                                    WHERE customer_id = $customer_id 
                                    AND productsizeid = $selected_size_id";

                if (mysqli_query($conn, $update_cart_query)) { ?>
                    <script type="text/javascript" src="swal/jquery.min.js"></script>
                    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
                    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'success',
                                text: "Item quantity updated in cart",
                                didClose: () => {
                                    window.location.replace('cust_product.php?page=product');
                                }
                            });
                        });
                    </script>
                <?php
                } else { ?>
                    <script type="text/javascript" src="swal/jquery.min.js"></script>
                    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
                    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'error',
                                text: 'Failed to add item to cart',
                                didClose: () => {
                                    window.location.replace('cust_product.php?page=product');
                                }
                            });
                        });
                    </script>
                <?php
                }
            } else {
                // Add new item to cart
                $add_to_cart_query = "INSERT INTO tbl_cart 
                                     (customer_id, productsizeid, quantity) 
                                     VALUES ($customer_id, $selected_size_id, $quantity)";
                if (mysqli_query($conn, $add_to_cart_query)) { ?>
                    <script type="text/javascript" src="swal/jquery.min.js"></script>
                    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
                    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'success',
                                text: "Item added to cart successfully",
                                didClose: () => {
                                    window.location.replace('cust_product.php?page=product');
                                }
                            });
                        });
                    </script>
                <?php
                } else { ?>
                    <script type="text/javascript" src="swal/jquery.min.js"></script>
                    <script type="text/javascript" src="swal/bootstrap.min.js"></script>
                    <script type="text/javascript" src="swal/sweetalert2@11.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'error',
                                text: 'Failed to add item to cart',
                                didClose: () => {
                                    window.location.replace('cust_product.php?page=product');
                                }
                            });
                        });
                    </script>
<?php
                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['productname']); ?> - Pet Store</title>
    <style>
        :root {
            --primary-color: #2874f0;
            --secondary-color: #fb641b;
            --light-gray: #f1f3f6;
            --dark-gray: #878787;
            --white: #ffffff;
            --black: #212121;
            --green: #388e3c;
        }

        body {
            font-family: 'Roboto', Arial, sans-serif;
            background-color: var(--light-gray);
            color: var(--black);
            margin: 0;
            padding: 0;
        }

        .product-container {
            max-width: 1200px;
            margin: 20px auto;
            background: var(--white);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            border-radius: 2px;
            padding: 20px;
        }

        .product-row {
            display: flex;
            flex-wrap: wrap;
        }

        .product-gallery {
            width: 45%;
            padding: 15px;
        }

        .main-image-container {
            border: 1px solid #f0f0f0;
            height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .main-image {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .thumbnail-container {
            display: flex;
            gap: 10px;
        }

        .thumbnail {
            width: 60px;
            height: 60px;
            border: 1px solid #f0f0f0;
            cursor: pointer;
            padding: 5px;
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .product-details {
            width: 55%;
            padding: 15px;
            position: relative;
        }

        .product-title {
            font-size: 24px;
            font-weight: 500;
            margin-bottom: 10px;
            color: var(--black);
        }

        .product-subtitle {
            font-size: 14px;
            color: var(--dark-gray);
            margin-bottom: 15px;
        }

        .rating-container {
            display: flex;
            align-items: center;
            gap: 4px;
            background: none !important;
            color: #333 !important;
            padding: 0 !important;
            margin: 4px 0 10px 0;
            font-size: 15px;
        }
        .rating-star {
            font-size: 12px;
            margin-right: 4px;
        }

        .rating-count {
            color: var(--primary-color);
            margin-left: 8px;
            font-weight: 500;
            cursor: pointer;
        }

        .price-container {
            margin: 20px 0;
        }

        .current-price {
            font-size: 28px;
            font-weight: 500;
        }

        .original-price {
            text-decoration: line-through;
            color: var(--dark-gray);
            margin-left: 10px;
            font-size: 18px;
        }

        .discount-percent {
            color: var(--green);
            font-size: 18px;
            font-weight: 500;
            margin-left: 10px;
        }

        .tax-info {
            color: var(--green);
            font-size: 14px;
            margin-top: 8px;
        }

        .size-section {
            margin: 25px 0;
        }

        .section-title {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 15px;
            color: var(--black);
        }

        .size-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .size-option {
            border: 1px solid #c2c2c2;
            padding: 8px 20px;
            border-radius: 2px;
            cursor: pointer;
            font-size: 14px;
        }

        .size-option.selected {
            border-color: var(--primary-color);
            background-color: #f0f8ff;
            color: var(--primary-color);
            font-weight: 500;
        }

        .quantity-section {
            margin: 25px 0;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            background: #f0f0f0;
            border: 1px solid #c2c2c2;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quantity-input {
            width: 50px;
            height: 30px;
            text-align: center;
            border-top: 1px solid #c2c2c2;
            border-bottom: 1px solid #c2c2c2;
            border-left: none;
            border-right: none;
        }

        .stock-info {
            font-size: 14px;
            color: var(--dark-gray);
            margin-left: 15px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin: 30px 0;
        }

        .btn-add-to-cart {
            background-color: var(--secondary-color);
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 2px;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .btn-buy-now {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 2px;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .delivery-info {
            border-top: 1px dashed #e0e0e0;
            padding-top: 20px;
            margin-top: 20px;
        }

        .delivery-option {
            display: flex;
            margin-bottom: 15px;
        }

        .delivery-icon {
            margin-right: 10px;
            color: var(--primary-color);
        }

        .delivery-text {
            font-size: 14px;
        }

        .delivery-highlight {
            color: var(--green);
            font-weight: 500;
        }

        .product-description {
            margin-top: 40px;
        }

        .description-title {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 15px;
            color: var(--black);
        }

        .description-content {
            font-size: 14px;
            line-height: 1.5;
            color: #212121;
        }

        .product-meta {
            margin-top: 20px;
            font-size: 14px;
            color: var(--dark-gray);
        }

        .meta-item {
            margin-bottom: 5px;
        }

        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            text-align: center;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Reviews Section Styles */
        .reviews-section {
            margin-top: 50px;
            border-top: 1px solid #e0e0e0;
            padding-top: 30px;
        }

        .reviews-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .overall-rating {
            text-align: center;
            margin-right: 40px;
            min-width: 120px;
        }

        .rating-large {
            font-size: 48px;
            font-weight: 500;
            color: var(--black);
            line-height: 1;
        }

        .rating-stars-large {
            color: #ffc107;
            font-size: 20px;
            margin: 5px 0;
        }

        .total-reviews {
            color: var(--dark-gray);
            font-size: 14px;
        }

        .rating-breakdown {
            flex: 1;
        }

        .rating-bar {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .rating-label {
            width: 80px;
            font-size: 14px;
            color: var(--dark-gray);
        }

        .rating-progress {
            flex: 1;
            height: 8px;
            background: #f0f0f0;
            border-radius: 4px;
            margin: 0 15px;
            overflow: hidden;
        }

        .rating-fill {
            height: 100%;
            background: #ffc107;
            border-radius: 4px;
        }

        .rating-count {
            width: 40px;
            font-size: 14px;
            color: var(--dark-gray);
            text-align: right;
        }

        .reviews-list {
            margin-top: 30px;
        }

        .review-item {
            border-bottom: 1px solid #f0f0f0;
            padding: 20px 0;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
        }

        .reviewer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            margin-right: 12px;
        }

        .reviewer-details {
            flex: 1;
        }

        .reviewer-name {
            font-weight: 500;
            color: var(--black);
            margin-bottom: 2px;
        }

        .review-date {
            font-size: 12px;
            color: var(--dark-gray);
        }

        .review-rating {
            color: #ffc107;
            font-size: 14px;
        }

        .review-content {
            font-size: 14px;
            line-height: 1.5;
            color: #212121;
            margin-top: 10px;
        }

        .no-reviews {
            text-align: center;
            padding: 40px 20px;
            color: var(--dark-gray);
        }

        .no-reviews-icon {
            font-size: 48px;
            color: #e0e0e0;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {

            .product-gallery,
            .product-details {
                width: 100%;
            }

            .reviews-header {
                flex-direction: column;
                text-align: center;
            }

            .overall-rating {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 20px;
                font-weight: 600;
                margin-left: -15px;
                margin-bottom: 20px;
            }

            .overall-rating .star {
                color: gold;
                font-size: 24px;
            }

            .overall-rating .count {
                font-size: 15px;
                color: #777;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar Start -->
    <?php include('usernav.php'); ?>
    <!-- Navbar End -->

    <!-- Product Detail Start -->
    <div class="product-container">
        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="product-row">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="main-image-container">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['productname']); ?>"
                        class="main-image">
                </div>
                <div class="thumbnail-container">
                    <div class="thumbnail">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Thumbnail 1">
                    </div>
                    <!-- Add more thumbnails if available -->
                </div>
            </div>

            <!-- Product Details -->
            <div class="product-details">
                <h1 class="product-title"><?php echo htmlspecialchars($product['productname']); ?></h1>
                <div class="product-subtitle"><?php echo htmlspecialchars($product['brandname']); ?></div>

                <div class="rating-container">
                    <span class="rating-star">★</span>
                    <span><?php echo $average_rating; ?></span>
                    <span class="rating-count">(<?php echo $review_count; ?> Ratings)</span>
                </div>




                <div class="price-container">
                    <span class="current-price" id="price_display">
                        <?php if ($selected_size): ?>
                            ₹<?php echo number_format($total_price, 2); ?>
                        <?php else: ?>
                            Select size to see price
                        <?php endif; ?>
                    </span>
                    <input type="hidden" id="base_price" value="<?php echo ($selected_size) ? $selected_size['price'] : 0; ?>">
                </div>

                <form method="POST" action="">
                    <!-- Size Selection -->
                    <div class="size-section">
                        <div class="section-title">Select Size</div>
                        <div class="size-options">
                            <?php foreach ($sizes as $size): ?>
                                <div class="size-option <?php echo ($selected_size && $selected_size['productsizeid'] == $size['productsizeid']) ? 'selected' : ''; ?>"
                                    onclick="selectSize(this, <?php echo $size['productsizeid']; ?>, <?php echo $size['price']; ?>, <?php echo $size['stock']; ?>)">
                                    <input type="radio" name="size_id" value="<?php echo $size['productsizeid']; ?>"
                                        id="size_<?php echo $size['productsizeid']; ?>"
                                        style="display: none;"
                                        <?php echo ($selected_size && $selected_size['productsizeid'] == $size['productsizeid']) ? 'checked' : ''; ?>>
                                    <label for="size_<?php echo $size['productsizeid']; ?>">
                                        <?php echo htmlspecialchars($size['size']); ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Quantity Selector -->
                    <div class="quantity-section">
                        <div class="section-title">Quantity</div>
                        <div class="quantity-selector">
                            <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
                            <input type="number" name="quantity" class="quantity-input" id="quantity_input"
                                value="<?php echo $quantity; ?>" min="1" max="<?php echo ($selected_size) ? $selected_size['stock'] : 1; ?>">
                            <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                            <span class="stock-info" id="stock_display">
                                <?php if ($selected_size): ?>
                                    <?php echo $selected_size['stock']; ?> available
                                <?php else: ?>
                                    Select size to see availability
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <button type="submit" name="add_to_cart" class="btn-add-to-cart">ADD TO CART</button>
                        <button type="button" class="btn-buy-now" onclick="buyNow()">BUY NOW</button>
                    </div>
                </form>

                <!-- Delivery Info -->
                <div class="delivery-info">

                    <div class="delivery-option">
                        <div class="delivery-icon">✓</div>
                        <div class="delivery-text">
                            <span class="delivery-highlight">7 days</span> replacement policy
                        </div>
                    </div>
                    <div class="delivery-option">
                        <div class="delivery-icon">✓</div>
                        <div class="delivery-text">
                            <span class="delivery-highlight">Cash on Delivery</span> available
                        </div>
                    </div>
                </div>

                <!-- Product Description -->
                <div class="product-description">
                    <div class="description-title">Description</div>
                    <div class="description-content">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </div>
                </div>

                <!-- Product Meta -->
                <div class="product-meta">
                    <div class="meta-item"><strong>Brand:</strong> <?php echo htmlspecialchars($product['brandname']); ?></div>
                    <div class="meta-item"><strong>Category:</strong> <?php echo htmlspecialchars($product['categoryname']); ?></div>
                    <div class="meta-item"><strong>Subcategory:</strong> <?php echo htmlspecialchars($product['subcategoryname']); ?></div>
                    <div class="meta-item"><strong>For:</strong> <?php echo htmlspecialchars($product['petname']); ?></div>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="reviews-section">
            <h2 class="description-title">Customer Reviews</h2>

            <?php if ($review_count > 0): ?>
                <div class="reviews-header">
                    <div class="overall-rating">
                        <div class="rating-large"><?php echo $average_rating; ?></div>
                        <div class="rating-stars-large">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span><?php echo $i <= round($average_rating) ? '★' : '☆'; ?></span>
                            <?php endfor; ?>
                        </div>
                        <div class="total-reviews"><?php echo $review_count; ?> Reviews</div>
                    </div>

                    <div class="rating-breakdown">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <div class="rating-bar">
                                <div class="rating-label"><?php echo $i; ?> Star</div>
                                <div class="rating-progress">
                                    <div class="rating-fill" style="width: <?php echo $review_count > 0 ? ($rating_distribution[$i - 1] / $review_count) * 100 : 0; ?>%"></div>
                                </div>
                                <div class="rating-count"><?php echo $rating_distribution[$i - 1]; ?></div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="reviews-list">
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-item">
                            <div class="review-header">
                                <div class="reviewer-info">
                                    <div class="reviewer-avatar">
                                        <?php echo strtoupper(substr($review['customer_name'], 0, 1)); ?>
                                    </div>
                                    <div class="reviewer-details">
                                        <div class="reviewer-name"><?php echo htmlspecialchars($review['customer_name']); ?></div>
                                        <div class="review-date"><?php echo date('F j, Y', strtotime($review['review_date'])); ?></div>
                                    </div>
                                </div>
                                <div class="review-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span><?php echo $i <= $review['rating'] ? '★' : '☆'; ?></span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="review-content">
                                <?php echo nl2br(htmlspecialchars($review['review_text'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-reviews">
                    <div class="no-reviews-icon">★</div>
                    <h3>No Reviews Yet</h3>
                    <p>Be the first to review this product!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- Product Detail End -->

    <!-- Footer Start -->
    <?php include('indexfooter.php'); ?>
    <!-- Footer End -->

    <script>
        // Function to handle size selection
        function selectSize(element, sizeId, price, stock) {
            // Remove selected class from all size options
            document.querySelectorAll('.size-option').forEach(option => {
                option.classList.remove('selected');
            });

            // Add selected class to clicked option
            element.classList.add('selected');

            // Check the corresponding radio button
            document.getElementById('size_' + sizeId).checked = true;

            // Update the hidden base price field
            document.getElementById('base_price').value = price;

            // Get the quantity input element
            const quantityInput = document.getElementById('quantity_input');

            // Update the max quantity allowed
            quantityInput.max = stock;

            // Update available stock display
            document.getElementById('stock_display').textContent = stock + ' available';

            // If current quantity exceeds new stock, adjust it
            if (parseInt(quantityInput.value) > stock) {
                quantityInput.value = stock;
            }

            // Update the price display
            updatePrice();
        }

        // Function to change quantity
        function changeQuantity(change) {
            const quantityInput = document.getElementById('quantity_input');
            let currentValue = parseInt(quantityInput.value) || 1;
            const maxQuantity = parseInt(quantityInput.max) || 1;
            const minQuantity = parseInt(quantityInput.min) || 1;

            // Calculate new value
            let newValue = currentValue + change;

            // Validate new value
            if (newValue < minQuantity) {
                newValue = minQuantity;
            } else if (newValue > maxQuantity) {
                newValue = maxQuantity;
            }

            // Update the input value
            quantityInput.value = newValue;

            // Update the price display
            updatePrice();
        }

        // Function to update price display
        function updatePrice() {
            const basePrice = parseFloat(document.getElementById('base_price').value) || 0;
            const quantity = parseInt(document.getElementById('quantity_input').value) || 1;
            const totalPrice = basePrice * quantity;

            const priceDisplay = document.getElementById('price_display');
            if (basePrice > 0) {
                priceDisplay.textContent = '₹' + totalPrice.toFixed(2);
            } else {
                priceDisplay.textContent = 'Select size to see price';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Set up event listener for direct quantity input changes
            document.getElementById('quantity_input').addEventListener('change', function() {
                const max = parseInt(this.max) || 1;
                const min = parseInt(this.min) || 1;
                let value = parseInt(this.value);

                // Validate input
                if (isNaN(value)) {
                    value = min;
                } else if (value < min) {
                    value = min;
                } else if (value > max) {
                    value = max;
                }

                this.value = value;
                updatePrice();
            });

            // Update price if we have a selected size on page load
            if (document.getElementById('base_price').value > 0) {
                updatePrice();
            }
        });
    </script>

    <script>
        function buyNow() {
            const selectedSize = document.querySelector('input[name="size_id"]:checked');
            const quantity = document.getElementById('quantity_input').value;

            if (!selectedSize) {
                alert('Please select a size');
                return;
            }

            window.location.href = 'cust_buynowcheckout.php?productsizeid=' + selectedSize.value + '&quantity=' + quantity;
        }
    </script>
</body>

</html>