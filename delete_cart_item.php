<?php
session_start();
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cart_id = $_POST['cart_id'];
    
    // Validate input
    if (!is_numeric($cart_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
        exit();
    }
    
    // Delete the cart item
    $sql = "DELETE FROM tbl_cart WHERE cart_id = $cart_id";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Item removed from cart']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error removing item: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>