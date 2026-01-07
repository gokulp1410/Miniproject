<?php
session_start();
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    
    // Validate input
    if (!is_numeric($customer_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
        exit();
    }
    
    // Clear the cart for this customer
    $sql = "DELETE FROM tbl_cart WHERE customer_id = $customer_id";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Cart cleared successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error clearing cart: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>