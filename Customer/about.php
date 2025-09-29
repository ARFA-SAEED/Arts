<?php

include("./Connection.php");
if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    echo '<div class="alert alert-' . htmlspecialchars($alert['type']) . '">' . htmlspecialchars($alert['message']) . '</div>';
    unset($_SESSION['alert']); // clear alert after showing it once
}

// Employee data fetch
$employees = [];
$sql = "SELECT Username, Employee_Designation, Employee_Img 
        FROM users 
        WHERE user_role = 'Employee' 
        ORDER BY User_id DESC";

$res = $conn->query($sql);
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $employees[] = $row;
    }
}
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity']; // jitni quantity cart me hai sab add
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
    <!-- ======== Page title ============ -->
    <title>Arts_About us</title>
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
            <img src="./Customer_theme/assets/img/hero/book1.png" alt="book">
        </div>
        <div class="book2">
            <img src="./Customer_theme/assets/img/hero/book2.png" alt="book">
        </div>
        <div class="container">
            <div class="page-heading">
                <h1>About Us</h1>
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
                            About Us
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- About Section Start -->
    <section class="about-section fix section-padding">
        <div class="container">
            <div class="about-wrapper">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                        <div class="about-image">
                            <img src="./Customer_theme/assets/img/about.jpg" alt="img">

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content">
                            <div class="section-title">
                                <h2 class="wow fadeInUp mb-20" data-wow-delay=".3s">About the Arts Online Store</h2>
                            </div>
                            <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                                Arts is an online shopping platform specializing in stationery, gift items, greeting
                                cards, dolls, files, handbags, wallets, and select beauty products. With the growing
                                demand for these products and the fast-paced modern lifestyle, customers can now
                                conveniently browse and order items online from home or office using credit cards, VPP,
                                cheques, or DD payments. The platform is designed to provide a seamless shopping
                                experience by offering detailed product descriptions, prices, and unique product IDs for
                                easy identification and ordering.
                            </p>
                            <p class="mt-3 wow fadeInUp" data-wow-delay=".7s">
                                The system allows both registered and guest users to browse products, but placing orders
                                requires registration. Once an order is placed, a unique order number is generated, and
                                delivery is handled according to the selected method. Customers can track their orders,
                                make payments, request replacements or returns within a week if unsatisfied, and access
                                warranty details where applicable. Admins manage products, employee accounts, and order
                                processing, while employees can update order statuses and delivery reports.
                                Additionally, customers can provide feedback and interact with FAQs to enhance their
                                shopping experience.
                            </p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cta Banner Section start  -->
    <section class="cta-banner-section fix section-padding pt-30">
        <div class="container">
            <div class="cta-banner-wrapper section-padding bg-cover"
                style="background-image: url('./Customer_theme/assets/img/cta-banner.jpg');">
                <div class="book-shape">
                    <img src="./Customer_theme/assets/img/book-shape.png" alt="shape-img">
                </div>
                <div class="girl-shape float-bob-x">
                    <img src="./Customer_theme/assets/img/girl-shape-2.png" alt="shape-img">
                </div>
                <div class="cta-content text-center">
                    <h2 class="mb-40 wow fadeInUp" data-wow-delay=".3s"
                        style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                        Arts – Your One-Stop Shop for<br>
                        Gifts, Stationery & More
                    </h2>
                    <p class="wow fadeInUp" data-wow-delay=".4s"
                        style="max-width:700px;margin:0 auto 25px;visibility: visible;animation-delay: .4s;animation-name: fadeInUp;">
                        From greeting cards, gift articles, dolls, files, handbags, wallets to beauty products –
                        explore a wide variety of items right from the comfort of your home or office.
                        Place your orders online through secure payment options including credit card, VPP, cheque, or
                        DD.
                    </p>
                    <a href="products.php" class="theme-btn wow fadeInUp" data-wow-delay=".5s"
                        style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                        Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section Start -->
    <section class="testimonial-section fix section-padding pt-0">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="mb-3 wow fadeInUp" data-wow-delay=".3s">Customer Feedback</h2>

            </div>
            <div class="swiper testimonial-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>
                                One of the most powerful takeaways from this book is the emphasis on adopting a mindset
                                of abundance and possibility. The idea that we can choose to see opportunities rather
                                than limitations is a game-changer.
                            </p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info">
                                    <div class="client-img bg-cover"
                                        style="background-image: url('./Customer_theme/assets/img/testimonial/01.jpg');">
                                        <div class="icon">
                                            <img class="shape" src="./Customer_theme/assets/img/testimonial/shape.svg"
                                                alt="img">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <h3>Ronald Richards</h3>
                                        <span>Marketing Coordinator</span>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                        </div>
                                    </div>
                                </div>


                                <div class="logo">
                                    <img src="./Customer_theme/assets/img/testimonial/logo1.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>
                                The idea that we can choose to see opportunities rather than limitations is a
                                game-changer. The book encourages readers to step out of their comfort zones and embrace
                                a more positive outlook on life.
                            </p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info">
                                    <div class="client-img bg-cover"
                                        style="background-image: url('./Customer_theme/assets/img/testimonial/02.jpg');">
                                        <div class="icon">
                                            <img class="shape" src="./Customer_theme/assets/img/testimonial/shape.svg"
                                                alt="img">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <h3>Dianne Russell</h3>
                                        <span>Project Manager</span>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                        </div>
                                    </div>
                                </div>


                                <div class="logo">
                                    <img src="./Customer_theme/assets/img/testimonial/logo2.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>
                                "The Art of Possibility" by Rosamund Stone Zander and Benjamin Zander is a
                                transformative read that challenges conventional thinking and opens up new
                                possibilities. As a reader, I found myself profoundly .
                            </p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info">
                                    <div class="client-img bg-cover"
                                        style="background-image: url('./Customer_theme/assets/img/testimonial/03.jpg');">
                                        <div class="icon">
                                            <img class="shape" src="./Customer_theme/assets/img/testimonial/shape.svg"
                                                alt="img">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <h3>Ronald Richards</h3>
                                        <span>Marketing Coordinator</span>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                        </div>
                                    </div>
                                </div>


                                <div class="logo">
                                    <img src="./Customer_theme/assets/img/testimonial/logo1.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>
                                From the very first chapter, the authors engage readers with inspiring stories and
                                practical insights. Benjamin Zander's experiences as a conductor bring a unique
                                perspective to leadership .
                            </p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info">
                                    <div class="client-img bg-cover"
                                        style="background-image: url('./Customer_theme/assets/img/testimonial/04.jpg');">
                                        <div class="icon">
                                            <img class="shape" src="./Customer_theme/assets/img/testimonial/shape.svg"
                                                alt="img">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <h3>Ronald Richards</h3>
                                        <span>Marketing Coordinator</span>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                        </div>
                                    </div>
                                </div>


                                <div class="logo">
                                    <img src="./Customer_theme/assets/img/testimonial/logo2.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section start -->
    <section class="team-section fix section-padding pt-0 margin-bottom-30">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="mb-3 wow fadeInUp" data-wow-delay=".3s" style="margin-top:140px;">Our Employees</h2>
                <p class="wow fadeInUp" data-wow-delay=".5s">
                    Meet our professional team members and their designations.
                </p>
            </div>
            <div class="array-button">
                <button class="array-prev"><i class="fal fa-arrow-left"></i></button>
                <button class="array-next"><i class="fal fa-arrow-right"></i></button>
            </div>
            <div class="swiper team-slider">
                <div class="swiper-wrapper">
                    <?php if (!empty($employees)): ?>
                        <?php foreach ($employees as $emp): ?>
                            <div class="swiper-slide">
                                <div class="team-box-items">
                                    <div class="team-image">
                                        <div class="thumb">
                                            <?php if (!empty($emp['Employee_Img'])): ?>
                                                <img style="height: 110px ; object-fit: cover; width:110px; border-radius:80px;
                               " src="Customer_theme/assets/img/team/<?= htmlspecialchars($emp['Employee_Img']) ?>"
                                                    alt="<?= htmlspecialchars($emp['Username']) ?>">
                                            <?php else: ?>
                                                <img src="./Customer_theme/assets/img/team/default.png" alt="No Image">
                                            <?php endif; ?>
                                        </div>
                                        <div class="shape-img">
                                            <img src="./Customer_theme/assets/img/team/shape-img.png" alt="shape">
                                        </div>
                                    </div>
                                    <div class="team-content text-center">
                                        <h6><?= htmlspecialchars($emp['Username']) ?></h6>
                                        <p><?= htmlspecialchars($emp['Employee_Designation'] ?? 'No Designation') ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center">No Employees Found</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- Team Section end -->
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
<Script>    // Auto-hide alerts after 4 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500); // remove after fade-out
        }
    }, 3000); // 3 seconds</Script>

</html>