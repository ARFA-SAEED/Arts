<?php
session_start();
include("Connection.php");

// Check if cart exists and is not empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $_SESSION['alert'] = ['type' => 'warning', 'message' => 'Your cart is empty.'];
    header("Location: shop-cart.php");
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['user_email'])) {
    $_SESSION['alert'] = ['type' => 'warning', 'message' => 'To place an order, you must be a registered customer.'];
    header("Location: ../Customer_Login_Register/Login_Signup.php");
    exit();
}

// Get user info
$user_email = $_SESSION['user_email'];
$userQuery = "SELECT * FROM users WHERE Email=? AND user_role='Customer'";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$userResult = $stmt->get_result();

if ($userResult->num_rows === 0) {
    $_SESSION['alert'] = ['type' => 'warning', 'message' => 'To place an order, you must be a registered customer.'];
    header("Location: ../Customer_Login_Register/Login_Signup.php");
    exit();
}

$user = $userResult->fetch_assoc();

// Collect order data from form (example: delivery_type, phone, notes)
$delivery_type = $_POST['delivery_type'] ?? 'Free'; // Free, Local, Flat
$phone = $_POST['phone'] ?? '';
$notes = $_POST['notes'] ?? '';

// Generate order number
function generateOrderNumber($delivery_type_code, $cart)
{
    $product_ids = '';
    foreach ($cart as $id => $item) {
        $product_ids .= str_pad($id, 7, '0', STR_PAD_LEFT); // 7 digits for each product ID
    }
    $order_seq = rand(10000000, 99999999); // 8 digit random number
    return $delivery_type_code . substr($product_ids, 0, 7) . $order_seq;
}

// Map delivery type to code
$delivery_code = match ($delivery_type) {
    'Free' => '1',
    'Local' => '2',
    'Flat' => '3',
    default => '0'
};

$order_number = generateOrderNumber($delivery_code, $_SESSION['cart']);

// Prepare products JSON
$products_json = json_encode($_SESSION['cart']);

// Calculate total amount
$total_amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// Insert order into database
$insertQuery = "INSERT INTO orders (order_number, customer, phone, email, delivery_type, products, total_amount, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($insertQuery);
$stmt->bind_param(
    "ssssssds",
    $order_number,
    $user['Username'],
    $phone,
    $user_email,
    $delivery_type,
    $products_json,
    $total_amount,
    $notes
);
if ($stmt->execute()) {
    // Clear the cart
    $_SESSION['cart'] = [];

    $_SESSION['alert'] = ['type' => 'success', 'message' => 'Your order has been placed successfully! Order Number: ' . $order_number];
    header("Location: shop-cart.php");
    exit();
} else {
    $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Error placing your order. Please try again.'];
    header("Location: shop-cart.php");
    exit();
}
?>