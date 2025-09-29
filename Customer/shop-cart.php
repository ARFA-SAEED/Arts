<?php

include("Connection.php");

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add_to_cart'])) {
    $id = $_POST['product_id'];
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'quantity' => 1,
            'image' => $image
        ];
    }
}

if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
}

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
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
    <!-- ======== Page title ============ -->
    <title>Arts_Cart</title>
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
                <h1>Cart</h1>
                <div class="page-header">
                    <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                        <li>
                            <a href="index.php">
                                Home
                            </a>
                        </li>
                        <li>
                            <i class="fa-solid fa-chevron-right"></i>
                        </li>
                        <li>
                            Arts Cart
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Shop Cart Section Start -->
    <div class="cart-section section-padding">
        <div class="container">
            <div class="main-cart-wrapper">
                <div class="row g-5">
                    <div class="col-xl-9">
                        <form method="post">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $grand_total = 0;
                                        if (!empty($_SESSION['cart'])) {
                                            foreach ($_SESSION['cart'] as $id => $item) {
                                                $total = $item['price'] * $item['quantity'];
                                                $grand_total += $total;
                                                ?>
                                                <tr data-id="<?php echo $id; ?>">
                                                    <td>
                                                        <span class="d-flex gap-3 align-items-center">
                                                            <span class="cart">
                                                                <img src="Customer_theme/assets/img/products/<?php echo $item['image']; ?>"
                                                                    alt="img" width="50">
                                                            </span>
                                                            <span
                                                                class="cart-title"><?php echo htmlspecialchars($item['name']); ?></span>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="cart-price" data-price="<?php echo $item['price']; ?>">
                                                            Rs <?php echo number_format($item['price'], 0); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="quantity-basket">
                                                            <input type="number" name="qty[<?php echo $id; ?>]" min="1" max="10"
                                                                value="<?php echo $item['quantity']; ?>"
                                                                class="form-control qty-input" style="width:70px;">
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="subtotal-price">
                                                            Rs <?php echo number_format($total, 0); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="?remove=<?php echo $id; ?>"
                                                            class="btn btn-danger btn-sm pt-2">Cancel</a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            echo "<tr><td colspan='5' class='text-center'>Your cart is empty</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php if (!empty($_SESSION['cart'])): ?>
                                <div class="cart-wrapper-footer mt-3">
                                    <a href="./Products.php" class="text-white">
                                        <div name="update_cart" class="theme-btn"> Update Cart</div>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="col-xl-3">
                        <div class="table-responsive cart-total">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Cart Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <span class="d-flex gap-5 align-items-center justify-content-between">
                                                <span class="sub-title">Total: </span>
                                                <span id="grandTotal" class="sub-price sub-price-total">Rs
                                                    <?php echo number_format($grand_total, 0); ?>
                                                </span>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <a href="checkout.php" class="theme-btn">Proceed to checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Live Update -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const qtyInputs = document.querySelectorAll(".qty-input");
            const grandTotalEl = document.getElementById("grandTotal");

            qtyInputs.forEach(input => {
                input.addEventListener("input", function () {
                    let row = this.closest("tr");
                    let price = parseFloat(row.querySelector(".cart-price").getAttribute("data-price"));
                    let qty = parseInt(this.value) || 0;
                    let subtotal = price * qty;

                    // Update row subtotal
                    row.querySelector(".subtotal-price").textContent = "Rs " + subtotal.toLocaleString();

                    // Update grand total
                    let grandTotal = 0;
                    document.querySelectorAll(".qty-input").forEach(inp => {
                        let r = inp.closest("tr");
                        let p = parseFloat(r.querySelector(".cart-price").getAttribute("data-price"));
                        let q = parseInt(inp.value) || 0;
                        grandTotal += p * q;
                    });
                    grandTotalEl.textContent = "Rs " + grandTotal.toLocaleString();
                });
            });
        });
    </script>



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