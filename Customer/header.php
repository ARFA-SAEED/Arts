<?php
session_start();
include("./Connection.php");

if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    echo '<div class="alert alert-' . htmlspecialchars($alert['type']) . '">' . htmlspecialchars($alert['message']) . '</div>';
    unset($_SESSION['alert']); // clear alert after showing it once
}

// Cart count calculation
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>

<!-- Cursor follower -->
<div class="cursor-follower"></div>

<!-- Preloader start -->
<div id="preloader" class="preloader">
    <div class="animation-preloader">
        <div class="spinner"></div>
        <div class="txt-loading">
            <span data-text-preloader="A" class="letters-loading">A</span>
            <span data-text-preloader="R" class="letters-loading">R</span>
            <span data-text-preloader="T" class="letters-loading">T</span>
            <span data-text-preloader="S" class="letters-loading">S</span>
        </div>
        <p class="text-center">Loading</p>
    </div>
    <div class="loader">
        <div class="row">
            <div class="col-3 loader-section section-left">
                <div class="bg"></div>
            </div>
            <div class="col-3 loader-section section-left">
                <div class="bg"></div>
            </div>
            <div class="col-3 loader-section section-right">
                <div class="bg"></div>
            </div>
            <div class="col-3 loader-section section-right">
                <div class="bg"></div>
            </div>
        </div>
    </div>
</div>

<!-- Back To Top start -->
<button id="back-top" class="back-to-top">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- Offcanvas Area start -->
<div class="fix-area">
    <div class="offcanvas__info">
        <div class="offcanvas__wrapper">
            <div class="offcanvas__content">
                <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                    <div class="offcanvas__logo">
                        <a href="index.php">
                            <img src="./Customer_theme/assets/img/logo/Arts_logo.png" alt="">
                        </a>
                    </div>
                    <div class="offcanvas__close">
                        <button><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <p class="text d-none d-xl-block">
                    Arts is a stationery shop offering arts, gift articles, greeting cards, dolls, files, handbags,
                    wallets, and beauty products. With high demand for items like greeting cards and gift articles,
                    we make shopping easier in today’s busy world by providing online ordering with multiple payment
                    options.
                </p>
                <div class="mobile-menu fix mb-3"></div>
                <div class="offcanvas__contact">
                    <h4>Contact Info</h4>
                    <ul>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon"><i class="fal fa-map-marker-alt"></i></div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="index.html">Shah Faisal , Malir , Karachi.</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15"><i class="fal fa-envelope"></i></div>
                            <div class="offcanvas__contact-text">
                                <a href="mailto:info@example.com"><span
                                        class="mailto:info@example.com">artsonlineshoppingcart@gmail.com</span></a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15"><i class="fal fa-clock"></i></div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="index.html">Mod-friday, 09am-05pm</a>
                            </div>
                        </li>
                    </ul>
                    <div class="social-icon d-flex align-items-center">
                        <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
                        <a href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="offcanvas__overlay"></div>

<div class="header-top-1">
    <div class="container">
        <div class="header-top-wrapper">
            <ul class="contact-list">
                <li><i class="far fa-envelope"></i><a
                        href="mailto:info@example.com">artsonlineshoppingcart@gmail.com</a></li>
                <li><i class="far fa-clock"></i><span>Sunday - Fri: 9 aM - 6 pM</span></li>
            </ul>
            <ul class="list">
                <li><i class="fa-light fa-comments"></i><a href="../Customer_Login_Register/Login_Signup.php">Signup</a>
                </li>
                <li><i class="fa-light fa-user"></i>
                    <a href="../Customer_Login_Register/Login_Signup.php"><button data-bs-toggle="modal"
                            data-bs-target="#loginModal">Login</button></a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Sticky Header Section start -->
<header class="header-1 sticky-header">
    <div class="mega-menu-wrapper">
        <div class="header-main">
            <div class="container">
                <div class="row">
                    <a href="index.php">
                        <img style="height:130px;position:absolute;left:100px;z-index:9999;bottom:-10px"
                            src="./Customer_theme/assets/img/logo/Arts logo.png" alt="">
                    </a>
                    <div class="col-6 col-md-6 col-lg-10 col-xl-8 col-xxl-10">
                        <div>
                            <div></div>
                            <div class="mean-menu-wrapper">
                                <div class="main-menu">
                                    <nav>
                                        <ul>
                                            <li><a href="index.php">Home</a></li>
                                            <li><a href="about.php">About</a></li>
                                            <li><a href="contact.php">Contact</a></li>
                                            <li><a href="products.php">Products</a></li>
                                            <li class="has-dropdown">
                                                <a>Others <i class="fas fa-angle-down"></i></a>
                                                <ul class="submenu">
                                                    <li><a href="faq.php">Faq's</a></li>
                                                    <li><a href="feedback.php">Feedback</a></li>
                                                    <li><a href="shop-cart.php">Arts Cart</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-2 col-xl-4 col-xxl-2">
                        <div class="header-right">
                            <div class="category-oneadjust gap-6 d-flex align-items-center"></div>
                            <div class="menu-cart">
                                <a href="shop-cart.php" class="cart-icon position-relative">
                                    <i class="fa-regular fa-cart-shopping"></i>
                                    <?php if ($cart_count > 0): ?>
                                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                                    <?php endif; ?>
                                </a>
                                <div class="header-humbager ml-30">
                                    <a class="sidebar__toggle" href="javascript:void(0)">
                                        <div class="bar-icon-2">
                                            <img src="./Customer_theme/assets/img/icon/icon-13.svg" alt="img">
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Main Header Section start -->
<header class="header-1">
    <div class="mega-menu-wrapper">
        <div class="header-main">
            <div class="container">
                <div class="row">
                    <a href="index.php">
                        <img style="height:130px;position:absolute;left:100px;z-index:9999;bottom:700px;"
                            src="./Customer_theme/assets/img/logo/Arts logo.png" alt="">
                    </a>
                    <div class="col-6 col-md-6 col-lg-10 col-xl-8 col-xxl-10">
                        <div>
                            <div></div>
                            <div class="mean__menu-wrapper">
                                <div class="main-menu" style="margin-left:400px; display:flex;">
                                    <nav>
                                        <ul>
                                            <li><a href="index.php">Home</a></li>
                                            <li><a href="about.php">About</a></li>
                                            <li><a href="contact.php">Contact</a></li>
                                            <li><a href="products.php">Products</a></li>
                                            <li class="has-dropdown">
                                                <a>Others <i class="fas fa-angle-down"></i></a>
                                                <ul class="submenu">
                                                    <li><a href="faq.php">Faq's</a></li>
                                                    <li><a href="feedback.php">Feedback</a></li>
                                                    <li><a href="shop-cart.php">Arts Cart</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-2 col-xl-4 col-xxl-2">
                        <div class="header-right">
                            <style>
                                .cart-icon {
                                    position: relative;
                                    display: inline-block;
                                }

                                .cart-badge {
                                    position: absolute;
                                    top: -7px;
                                    height: 18px;
                                    right: 30px;
                                    background: var(--theme);
                                    color: white;
                                    font-size: 12px;
                                    font-weight: bold;
                                    border-radius: 50%;
                                    padding: 4px 6px;
                                    line-height: 1;
                                }
                            </style>
                            <div class="menu-cart">
                                <a href="shop-cart.php" class="cart-icon position-relative">
                                    <i class="fa-regular fa-cart-shopping"></i>
                                    <span class="cart-badge"><?php echo $cart_count; ?></span>
                                </a>
                                <div class="header-humbager ml-30">
                                    <a class="sidebar__toggle">
                                        <div class="bar-icon-2">
                                            <img src="./Customer_theme/assets/img/icon/icon-13.svg" alt="img">
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>