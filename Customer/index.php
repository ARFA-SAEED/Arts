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
    <!-- Hero Section start  -->
    <div class="hero-section hero-1 fix">
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-8 col-lg-6">
                    <div class="hero-items">

                        <div class="frame-shape1 float-bob-x">
                            <img src="./Customer_theme/assets/img/hero/frame.png" alt="shape-img">
                        </div>
                        <div class="frame-shape2 float-bob-y">
                            <img src="./Customer_theme/assets/img/hero/frame-2.png" alt="shape-img">
                        </div>
                        <div class="frame-shape3">
                            <img src="./Customer_theme/assets/img/hero/xstar.png" alt="img">
                        </div>
                        <div class="frame-shape4 float-bob-x">
                            <img src="./Customer_theme/assets/img/hero/frame-shape.png" alt="img">
                        </div>
                        <div class="bg-shape1">
                            <img src="./Customer_theme/assets/img/hero/bg-shape.png" alt="img">
                        </div>
                        <div class="bg-shape2">
                            <img src="./Customer_theme/assets/img/hero/bg-shape2.png" alt="shape-img">
                        </div>
                        <div class="hero-content">
                            <h1 class="wow fadeInUp" data-wow-delay=".5s">
                                Discover New Arts <br>Products
                                at Unbeatable Prices
                            </h1>


                        </div>

                    </div>
                </div>
                <div class="col-12 col-xl-4 col-lg-6">
                    <div class="girl-image">
                        <img class=" float-bob-x" src="./Customer_theme/assets/img/hero/hero-girl.png" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Section start -->
    <section class="feature-section fix section-padding">
        <div class="container">
            <div class="feature-wrapper">

                <!-- Return & Refund -->
                <div class="feature-box-items wow fadeInUp" data-wow-delay=".2s">
                    <div class="icon">
                        <i class="icon-icon-1"></i>
                    </div>
                    <div class="content">
                        <h3>Return & Refund</h3>
                        <p>Return or replace within 7 days. Money-back guaranteed!</p>
                    </div>
                </div>

                <!-- Secure Payment -->
                <div class="feature-box-items wow fadeInUp" data-wow-delay=".4s">
                    <div class="icon">
                        <i class="icon-icon-2"></i>
                    </div>
                    <div class="content">
                        <h3>Secure Payment</h3>
                        <p>Pay safely via credit card, VPP, cheque, or DD.</p>
                    </div>
                </div>

                <!-- Fast Delivery -->
                <div class="feature-box-items wow fadeInUp" data-wow-delay=".6s">
                    <div class="icon">
                        <i class="icon-icon-3"></i>
                    </div>
                    <div class="content">
                        <h3>Fast Delivery</h3>
                        <p>Orders dispatched quickly to your doorstep.</p>
                    </div>
                </div>

                <!-- Order Tracking -->
                <div class="feature-box-items wow fadeInUp" data-wow-delay=".8s">
                    <div class="icon">
                        <i class="icon-icon-4"></i>
                    </div>
                    <div class="content">
                        <h3>Order Tracking</h3>
                        <p>Track your orders anytime with your account.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>




    <?php
    include("Connection.php");

    // Define categories and number of products per category
    $categories = [
        'Greeting Cards' => 1,
        'Stationery' => 1,
        'Dolls' => 1,
        'Handbags' => 1,
        'Gift Articles' => 1,
        'Beauty Products' => 1,
        'Arts' => 1,
        'Wallets' => 1,
        'Files' => 1
    ];

    // Collect products
    $products = [];
    foreach ($categories as $catName => $limit) {
        $stmt = $conn->prepare("
        SELECT p.* FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        WHERE c.name = ?
        ORDER BY RAND()
        LIMIT ?
    ");
        $stmt->bind_param("si", $catName, $limit);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $products[] = $row;
        }
    }
    ?>
    <!-- Shop Section start -->
    <section class="shop-section section-padding fix pt-0">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title wow fadeInUp" data-wow-delay=".3s">
                    <h2>Featured Products</h2>
                </div>
                <a href="products.php" class="theme-btn transparent-btn wow fadeInUp" data-wow-delay=".5s">
                    Explore More <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>

            <div class="swiper book-slider wow fadeInUp" data-wow-delay=".7s">
                <div class="swiper-wrapper">
                    <?php foreach ($products as $row): ?>
                        <div class="swiper-slide">
                            <div class="shop-box-items style-2 shadow-sm">
                                <!-- Product Image -->
                                <div class="book-thumb center">
                                    <a href="shop-details.php?id=<?php echo $row['product_id']; ?>">
                                        <img src="Customer_theme/assets/img/products/<?php echo !empty($row['image']) ? $row['image'] : 'default.png'; ?>"
                                            alt="<?php echo htmlspecialchars($row['name']); ?>">
                                    </a>
                                </div>

                                <!-- Product Info -->
                                <div class="shop-content">
                                    <h3>

                                        <?php echo htmlspecialchars($row['name']); ?>

                                    </h3>
                                    <?php if (!empty($row['description'])): ?>
                                        <p class="des-para"><?php echo $row['description']; ?></p>
                                    <?php endif; ?>

                                    <ul class="price-list">
                                        <li>Rs <?php echo number_format($row['price'], 0); ?></li>
                                    </ul>


                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>



                </div>
            </div>
        </div>
    </section>
    <!-- Shop Section end -->







    <?php

    // run query to get categories
    $sql = "SELECT category_id, name, description FROM categories";
    $result = $conn->query($sql);
    ?>

    <!-- categories -->
    <section class="book-catagories-section fix section-padding">
        <div class="container">
            <div class="book-catagories-wrapper">
                <div class="section-title text-center">
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">Top Categories</h2>
                </div>
                <div class="array-button">
                    <button class="array-prev"><i class="fal fa-arrow-left"></i></button>
                    <button class="array-next"><i class="fal fa-arrow-right"></i></button>
                </div>
                <div class="swiper book-catagories-slider">
                    <div class="swiper-wrapper">

                        <?php
                        // Fetch categories from DB
                        $result = $conn->query("SELECT * FROM categories ORDER BY category_id ASC");

                        if ($result && $result->num_rows > 0) {
                            $count = 1;
                            while ($row = $result->fetch_assoc()) {
                                ?>
                                <div class="swiper-slide">
                                    <div class="book-catagories-items">
                                        <div class="book-thumb">
                                            <!-- ✅ fetch image from DB -->
                                            <img src="./Customer_theme/assets/img/Categories/<?php echo htmlspecialchars($row['image']); ?>"
                                                alt="<?php echo htmlspecialchars($row['name']); ?>"
                                                style="width:80%; border-radius:200px; height:200px;object-fit:cover;">
                                            <div class="circle-shape">
                                                <img src="./Customer_theme/assets/img/circle-shapecatagory.png" alt="shape-img">
                                            </div>
                                        </div>
                                        <div class="number"><?php echo str_pad($count, 2, '0', STR_PAD_LEFT); ?></div>
                                        <h3>
                                            <a href="shop.php?category=<?php echo $row['category_id']; ?>">
                                                <?php echo htmlspecialchars($row['name']); ?>
                                            </a>
                                        </h3>
                                        <p class="cat-desc">
                                            <?php echo htmlspecialchars($row['description']); ?>
                                        </p>
                                    </div>
                                </div>
                                <?php
                                $count++;
                            }
                        } else {
                            echo "<p style='text-align:center;'>⚠️ No categories found in DB.</p>";
                        }
                        ?>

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
                    <a href="Products.php" class="theme-btn wow fadeInUp" data-wow-delay=".5s"
                        style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                        Shop Now <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <!-- Testimonial Section start  -->
    <section class="testimonial-section fix section-padding pt-0">
        <div class="container">
            <div class="section-title text-left">
                <h2 class="mb-3 wow fadeInUp" style="margin-top:50px" data-wow-delay=".3s">What our customers say</h2>

            </div>

            <div class="swiper testimonial-slider">
                <div class="swiper-wrapper">

                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>
                                “Great selection of greeting cards and a gift hamper. Smooth checkout, timely delivery,
                                and neat packaging. Highly recommended!”
                            </p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info d-flex">
                                    <div class="client-img bg-cover me-3"
                                        style="background-image: url('./Customer_theme/assets/img/testimonial/customer1.jpg'); width:72px;height:72px;border-radius:8px;">
                                        <div class="icon">
                                            <img class="shape" src="./Customer_theme/assets/img/testimonial/shape.svg"
                                                alt="img">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <h3>Amna Khan</h3>
                                        <span>Regular Customer</span>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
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

                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>
                                "Their handbags quality surprised me — sturdy and stylish. Customer support answered my
                                questions about variants quickly. Will buy again from Arts online store.""
                            </p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info d-flex">
                                    <div class="client-img bg-cover me-3"
                                        style="background-image: url('./Customer_theme/assets/img/testimonial/customer2.jpg'); width:72px;height:72px;border-radius:8px;">
                                        <div class="icon">
                                            <img class="shape" src="./Customer_theme/assets/img/testimonial/shape.svg"
                                                alt="img">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <h3>Bilal Hussain</h3>
                                        <span>Designer</span>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="logo">
                                    <img src="./Customer_theme/assets/img/testimonial/logo2.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>
                                "The gift articles are unique and perfect for birthdays. The site shows stock and
                                product
                                details clearly — helped me pick the right item without visiting the shop.""
                            </p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info d-flex">
                                    <div class="client-img bg-cover me-3"
                                        style="background-image: url('./Customer_theme/assets/img/testimonial/customer3.jpg'); width:72px;height:72px;border-radius:8px;">
                                        <div class="icon">
                                            <img class="shape" src="./Customer_theme/assets/img/testimonial/shape.svg"
                                                alt="img">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <h3>Sara Ahmed</h3>
                                        <span>Teacher</span>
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
                                    <img src="./Customer_theme/assets/img/testimonial/logo3.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 4 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card-items">
                            <p>
                                "I had to return an item — the return process was simple and the refund was processed
                                fast.
                                Appreciate the clear policies and friendly staff.""
                            </p>
                            <div class="client-info-wrapper d-flex align-items-center justify-content-between">
                                <div class="client-info d-flex">
                                    <div class="client-img bg-cover me-3"
                                        style="background-image: url('./Customer_theme/assets/img/testimonial/customer4.jpg'); width:72px;height:72px;border-radius:8px;">
                                        <div class="icon">
                                            <img class="shape" src="./Customer_theme/assets/img/testimonial/shape.svg"
                                                alt="img">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <h3>Omar Raza</h3>
                                        <span>Office Manager</span>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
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
    <!-- Testimonial Section end  -->
    <!-- News Section start -->
    <section class="news-section fix section-padding section-bg">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="mb-3 wow fadeInUp">Latest News & Updates</h2>
            </div>
            <div class="row">
                <?php
                // Fetch latest 4 news
                $result = $conn->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 4");

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $title = htmlspecialchars($row['title']);
                        $description = strip_tags($row['description']);
                        $date = $row['created_at'];
                        $news_id = $row['news_id'];

                        // ✅ Image Handling
                        $default_image = "./Customer_theme/assets/img/news/no-image.jpg";
                        if (!empty($row['image'])) {
                            $image_path = "./Customer_theme/assets/img/news/" . $row['image'];
                            // Check if file exists
                            if (file_exists($image_path)) {
                                $image = $image_path;
                            } else {
                                $image = $default_image;
                            }
                        } else {
                            $image = $default_image;
                        }
                        ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp mb-4">
                            <div class="news-card-items">
                                <div class="news-image">
                                    <img src="<?= htmlspecialchars($image) ?>" alt="<?= $title ?>" class="img-fluid"
                                        style="height: 200px; object-fit: cover;">
                                </div>
                                <div class="news-content">
                                    <ul class="mb-2 list-unstyled d-flex justify-content-start gap-2">
                                        <li>
                                            <i class="fa-light fa-calendar-days"></i>
                                            <?= date("d M, Y", strtotime($date)) ?>
                                        </li>
                                        <li><i class="fa-regular fa-user"></i> By Admin</li>
                                    </ul>
                                    <h3>
                                        <a href="news-details.php?id=<?= $news_id ?>">
                                            <?= $title ?>
                                        </a>
                                    </h3>
                                    <p><?= substr($description, 0, 60) ?>...</p>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p class='text-center'>No news available right now.</p>";
                }
                ?>
            </div>
        </div>
    </section>
    <!-- News Section end -->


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
<script>    // Auto-hide alerts after 4 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500); // remove after fade-out
        }
    }, 3000); // 3 seconds </script>

</html>