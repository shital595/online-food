<?php
// Check if the necessary POST data is set
if(isset($_POST['amount']) && isset($_POST['u_id']) && isset($_POST['title']) && isset($_POST['quantity']) && isset($_POST['price'])) {
    // Retrieve the order details
    $amount = $_POST['amount'];
    $u_id = $_POST['user_id'];
    $title = $_POST['title'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    
    // Perform any necessary validation and processing here
    
    // For demonstration purposes, let's assume the payment is successful
    $payment_successful = true;
    
    if($payment_successful) {
        // Payment successful, redirect back to the homepage
        header("Location: index.php");
        exit();
    } else {
        // Payment failed, handle accordingly (e.g., display error message)
        echo "Payment failed. Please try again.";
    }
} else {
    // Redirect to an error page or handle invalid request
    echo "Invalid request. Please try again.";
}
?>
