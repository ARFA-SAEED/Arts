<?php
include("Connection.php");

// -------- Place Order Logic --------
if (isset($_POST['place_order'])) {

    // User inputs
    $firstName = mysqli_real_escape_string($conn, $_POST['user_first_name']);
    $lastName = mysqli_real_escape_string($conn, $_POST['user_last_name']);
    $customer = $firstName . " " . $lastName;
    $deliveryType = $_POST['delivery_type'];
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    if (empty($_SESSION['cart'])) {
        $_SESSION['error'] = "Your cart is empty!";
        header("Location: checkout.php");
        exit();
    }

    // Convert cart to JSON
    $productsJson = json_encode($_SESSION['cart']);

    // Insert order (status pending)
    $sql = "INSERT INTO orders (customer, phone, email, address, order_date, delivery_type, status, products, notes) 
            VALUES ('$customer', '$phone', '$email', '$address', CURDATE(), '$deliveryType', 'Pending', '$productsJson', '$notes')";

    if ($conn->query($sql)) {
        $orderId = $conn->insert_id;

        // Unique 16-digit order number
        $firstProductId = array_key_first($_SESSION['cart']);
        $deliveryDigit = ($deliveryType == "Free") ? 1 : (($deliveryType == "Local") ? 2 : 3);
        $orderNumber = $deliveryDigit . str_pad($firstProductId, 7, "0", STR_PAD_LEFT) . str_pad($orderId, 8, "0", STR_PAD_LEFT);

        // Update order_number
        $conn->query("UPDATE orders SET order_number='$orderNumber' WHERE order_id=$orderId");

        // Clear cart
        unset($_SESSION['cart']);

        $_SESSION['success'] = "✅ Your order has been placed! Order No: $orderNumber";
        header("Location: checkout.php");
        exit();
    } else {
        $_SESSION['error'] = "Something went wrong. Please try again!";
        header("Location: checkout.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="gramentheme">
    <meta name="description" content="Bookle - Book Store WooCommerce Html Template ">
    <!-- ======== Page title =====
     
    CSS to truncate description to 3 lines -->
    <style>
        .shop-content p {
            font-size: 13px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            /* Show only 3 lines */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 10px;
        }

        .shop-content {
            padding: 10px;
        }

        .shop-button {
            background-color: var(--bg);
            border-radius: 25px;
        }
    </style>

    <title>Arts_Homepage</title>
    <!--<< Favcion >>-->
    <link rel="shortcut icon" href="Customer_theme/img/favicon.png">
    <!--<< Bootstrap min.css >>-->
    <link rel="stylesheet" href="Customer_theme/assets/css/bootstrap.min.css">
    <!--<< All Min Css >>-->
    <link rel="stylesheet" href="Customer_theme/assets/css/all.min.css">
    <!--<< Animate.css >>-->
    <link rel="stylesheet" href="Customer_theme/assets/css/animate.css">
    <!--<< Magnific Popup.css >>-->
    <link rel="stylesheet" href="Customer_theme/assets/css/magnific-popup.css">
    <!--<< MeanMenu.css >>-->
    <link rel="stylesheet" href="Customer_theme/assets/css/meanmenu.css">
    <!--<< Swiper Bundle.css >>-->
    <link rel="stylesheet" href="Customer_theme/assets/css/swiper-bundle.min.css">
    <!--<< Nice Select.css >>-->
    <link rel="stylesheet" href="Customer_theme/assets/css/nice-select.css">
    <!--<< Icomoon.css >>-->
    <link rel="stylesheet" href="Customer_theme/assets/css/icomoon.css">
    <!--<< Main.css >>-->
    <link rel="stylesheet" href="Customer_theme/assets/css/main.css">

</head>

<body>
    <?php include 'header.php'; ?>
    <!-- Breadcumb Section Start -->
    <div class="breadcrumb-wrapper">
        <div class="book1">
            <img src="Customer_theme/assets/img/hero/book1.png" alt="book">
        </div>
        <div class="book2">
            <img src="Customer_theme/assets/img/hero/book2.png" alt="book">
        </div>
        <div class="container">
            <div class="page-heading">
                <h1>Checkout</h1>
                <div class="page-header">
                    <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                        <li>
                            <a href="index.html">
                                Home
                            </a>
                        </li>
                        <li>
                            <i class="fa-solid fa-chevron-right"></i>
                        </li>
                        <li>
                            Checkout
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php

    include("Connection.php");

    // -------- Place Order Logic --------
    if (isset($_POST['place_order'])) {
        $firstName = $_POST['user_first_name'];
        $lastName = $_POST['user_last_name'];
        $customer = $firstName . " " . $lastName;
        $deliveryType = $_POST['delivery_type'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $notes = $_POST['notes'];

        // Cart ko JSON banake save karna
        $productsJson = json_encode($_SESSION['cart']);

        // Insert order
        $sql = "INSERT INTO orders (customer, order_date, delivery_type, status, products) 
            VALUES ('$customer', CURDATE(), '$deliveryType', 'Pending', '$productsJson')";
        $conn->query($sql);

        $orderId = $conn->insert_id;

        // Unique 16-digit order number
        $firstProduct = array_key_first($_SESSION['cart']);
        $deliveryDigit = ($deliveryType == "Free") ? 1 : (($deliveryType == "Local") ? 2 : 3);
        $orderNumber = $deliveryDigit . str_pad($firstProduct, 7, "0", STR_PAD_LEFT) . str_pad($orderId, 8, "0", STR_PAD_LEFT);

        // Update order_number
        $conn->query("UPDATE orders SET order_number='$orderNumber' WHERE order_id=$orderId");

        $_SESSION['success'] = "✅ Your order has been placed! Order No: $orderNumber";
        header("Location: checkout.php");
        exit();
    }
    ?>

    <!-- Checkout Section Start -->
    <section class="checkout-section fix section-padding">
        <div class="container">
            <div class="row g-5">

                <!-- Billing Form -->
                <div class="col-lg-9">
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?php echo $_SESSION['success'];
                            unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <div class="checkout-single-wrapper">
                            <div class="checkout-single boxshado-single">
                                <h4>Billing Details</h4>
                                <div class="checkout-single-form">
                                    <div class="row g-4">
                                        <div class="col-lg-6 col-md-6">
                                            <div class="input-single">
                                                <span>First Name*</span>
                                                <input type="text" name="user_first_name" required
                                                    placeholder="First Name">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="input-single">
                                                <span>Last Name*</span>
                                                <input type="text" name="user_last_name" required
                                                    placeholder="Last Name">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="input-single">
                                                <span>Phone*</span>
                                                <input type="text" name="phone" required placeholder="Phone">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="input-single">
                                                <span>Email*</span>
                                                <input type="email" name="email" required placeholder="Email">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="input-single">
                                                <span>Address*</span>
                                                <input type="text" name="address" required
                                                    placeholder="Enter your address">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="input-single">
                                                <span>Order Notes (optional)</span>
                                                <textarea name="notes"
                                                    placeholder="Special notes for delivery..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-3">
                    <div class="checkout-order-area">
                        <h3>Your Order</h3>
                        <div class="product-checout-area">

                            <div class="checkout-item d-flex align-items-center justify-content-between">
                                <p>Product</p>
                                <p>Subtotal</p>
                            </div>

                            <?php
                            $total = 0;
                            if (!empty($_SESSION['cart'])) {
                                foreach ($_SESSION['cart'] as $id => $item) {
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                                    echo "<div class='checkout-item d-flex align-items-center justify-content-between'>
                                        <p>{$item['name']} (x{$item['quantity']})</p>
                                        <p>Rs {$subtotal}</p>
                                      </div>";
                                }
                            }
                            ?>

                            <!-- Delivery Options -->
                            <div class="checkout-item d-flex justify-content-between mt-3">
                                <p>Shipping</p>
                                <div class="shopping-items">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delivery_type" value="VPP"
                                            required>
                                        <label class="form-check-label">VPP</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delivery_type"
                                            value="Cheque">
                                        <label class="form-check-label">Cheque</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delivery_type"
                                            value="Credit Card">
                                        <label class="form-check-label">Credit Card</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delivery_type" value="DD">
                                        <label class="form-check-label">DD</label>
                                    </div>

                                </div>
                            </div>

                            <div class="checkout-item d-flex align-items-center justify-content-between mt-3">
                                <p>Total</p>
                                <p>Rs <?php echo $total; ?></p>
                            </div>

                            <button type="submit" name="place_order" class="btn btn-primary w-100 mt-3">
                                Place Order
                            </button>
                            <img style="height: 200px ;margin-top:40px;" src="./Customer_theme/assets/img/Checkout.webp"
                                alt="no img">

                        </div>
                    </div>
                </div>

                </form>
            </div>
        </div>
    </section>
    <!-- Checkout Section End -->

    <style>
        /* Optional: add responsive spacing */
        @media (max-width: 991px) {
            .checkout-order-area {
                margin-top: 30px;
            }
        }
    </style>

    <?php
    include("./footer.php");
    ?>

    <script src="./Customer_theme/assets/js/ajax.mail.js"></script>
    <!--<< All JS Plugins >>-->
    <script src="./Customer_theme/assets/js/jquery-3.7.1.min.js"></script>
    <!--<< Viewport Js >>-->
    <script src="./Customer_theme/assets/js/viewport.jquery.js"></script>
    <!--<< Bootstrap Js >>-->
    <script src="./Customer_theme/assets/js/bootstrap.bundle.min.js"></script>
    <!--<< Nice Select Js >>-->
    <script src="./Customer_theme/assets/js/jquery.nice-select.min.js"></script>
    <!--<< Waypoints Js >>-->
    <script src="./Customer_theme/assets/js/jquery.waypoints.js"></script>
    <!--<< Counterup Js >>-->
    <script src="./Customer_theme/assets/js/jquery.counterup.min.js"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="./Customer_theme/assets/js/swiper-bundle.min.js"></script>
    <!--<< Magnific Popup Js >>-->
    <script src="./Customer_theme/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="./Customer_theme/assets/js/jquery.meanmenu.min.js"></script>
    <!--<< Wow Animation Js >>-->
    <script src="./Customer_theme/assets/js/wow.min.js"></script>
    <!-- Gsap -->
    <script src="./Customer_theme/assets/js/gsap.min.js"></script>
    <!--<< Main.js >>-->
    <script src="./Customer_theme/assets/js/main.js"></script>
</body>

</html>