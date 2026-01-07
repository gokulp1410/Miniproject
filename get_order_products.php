<?php
session_start();
include('connection.php');

if (!isset($_SESSION['login_id'])) {
    exit('Unauthorized');
}

$customer_id = $_SESSION['customer_id'];
$order_id = intval($_GET['order_id']);

// Verify order belongs to customer and is delivered
$check_query = "SELECT * FROM tblordermaster WHERE ordermaster_id = $order_id AND customer_id = $customer_id AND order_status = 'Delivered'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    echo '<div class="alert alert-danger">Order not found or not eligible for review.</div>';
    exit();
}

// Fetch products from the order
$products_query = "SELECT DISTINCT p.productid, p.productname, p.image, ps.size 
                  FROM tblorder o 
                  JOIN tblproductsize ps ON o.productsizeid = ps.productsizeid 
                  JOIN tblproduct p ON ps.productid = p.productid 
                  WHERE o.ordermaster_id = $order_id";
$products_result = mysqli_query($conn, $products_query);

if (mysqli_num_rows($products_result) > 0) {
    while ($product = mysqli_fetch_assoc($products_result)) {
        // Check if review already exists
        $review_query = "SELECT * FROM tblreviews WHERE ordermaster_id = $order_id AND product_id = {$product['productid']} AND customer_id = $customer_id";
        $review_result = mysqli_query($conn, $review_query);
        $existing_review = mysqli_fetch_assoc($review_result);
        
        echo '
        <div class="review-product-item mb-4 p-3 border rounded">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <img src="admin/productimg/' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['productname']) . '" class="img-fluid rounded" style="max-height: 80px; object-fit: cover;">
                </div>
                <div class="col-md-6">
                    <h6 class="mb-1">' . htmlspecialchars($product['productname']) . '</h6>
                    <p class="text-muted mb-0">Size: ' . htmlspecialchars($product['size']) . '</p>
                </div>
                <div class="col-md-4">
                    <form class="review-form" data-product-id="' . $product['productid'] . '" onsubmit="return submitReview(this)">
                        <input type="hidden" name="ordermaster_id" value="' . $order_id . '">
                        <input type="hidden" name="product_id" value="' . $product['productid'] . '">
                        <input type="hidden" name="submit_review" value="1">
                        
                        <div class="rating-stars mb-2">
                            <span class="star' . ($existing_review && $existing_review['rating'] >= 1 ? ' active' : '') . '" data-rating="1">★</span>
                            <span class="star' . ($existing_review && $existing_review['rating'] >= 2 ? ' active' : '') . '" data-rating="2">★</span>
                            <span class="star' . ($existing_review && $existing_review['rating'] >= 3 ? ' active' : '') . '" data-rating="3">★</span>
                            <span class="star' . ($existing_review && $existing_review['rating'] >= 4 ? ' active' : '') . '" data-rating="4">★</span>
                            <span class="star' . ($existing_review && $existing_review['rating'] >= 5 ? ' active' : '') . '" data-rating="5">★</span>
                        </div>
                        <input type="hidden" id="rating_' . $product['productid'] . '" name="rating" value="' . ($existing_review ? $existing_review['rating'] : '0') . '" required>
                        
                        <textarea name="review_text" class="review-textarea form-control mb-2" placeholder="Share your experience with this product..." required>' . ($existing_review ? htmlspecialchars($existing_review['review_text']) : '') . '</textarea>
                        
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            ' . ($existing_review ? 'Update Review' : 'Submit Review') . '
                        </button>
                    </form>
                </div>
            </div>
        </div>';
    }
} else {
    echo '<div class="alert alert-info">No products found for this order.</div>';
}
?>