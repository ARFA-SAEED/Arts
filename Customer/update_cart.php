<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['product_id']) && isset($_POST['change'])) {
    $product_id = $_POST['product_id'];
    $change = (int) $_POST['change'];

    // Check if product exists in cart
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $change;

        // Remove from cart if quantity <= 0
        if ($_SESSION['cart'][$product_id]['quantity'] <= 0) {
            unset($_SESSION['cart'][$product_id]);
            echo json_encode([
                'quantity' => 0,
                'name' => '',
                'price' => 0,
                'image' => ''
            ]);
            exit;
        }

        echo json_encode([
            'quantity' => $_SESSION['cart'][$product_id]['quantity'],
            'name' => $_SESSION['cart'][$product_id]['name'],
            'price' => $_SESSION['cart'][$product_id]['price'],
            'image' => $_SESSION['cart'][$product_id]['image']
        ]);
        exit;
    }
}

// Default response if product not found
echo json_encode([
    'quantity' => 0,
    'name' => '',
    'price' => 0,
    'image' => ''
]);
exit;
