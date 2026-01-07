<?php
session_start();
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cart_id = $_POST['cart_id'];
    $quantity = $_POST['quantity'];
    
    // Validate inputs
    if (!is_numeric($cart_id) || !is_numeric($quantity) || $quantity < 1) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
        exit();
    }
    
    // Update the cart item
    $sql = "UPDATE tbl_cart SET quantity = $quantity WHERE cart_id = $cart_id";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Cart updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error updating cart: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>