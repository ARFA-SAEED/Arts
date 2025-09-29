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
    <title>Arts_Feedback</title>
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
    <!-- Feedback & Feedback Form Section Start -->
    <section class="feedback-section section-padding bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10 text-center wow animate__animated animate__fadeInUp" data-wow-delay=".2s"
                    data-wow-offset="200">
                    <h2 class="section-title">Share Your Experience With Arts</h2>

                </div>
            </div>

            <div class="row mt-5">
                <!-- Feedback Display Column -->
                <div class="col-lg-6 wow animate__animated animate__fadeInLeft" data-wow-delay=".3s"
                    data-wow-offset="200">
                    <!-- Feedback Item 1 -->
                    <div class="feedback-item p-4 bg-white shadow-sm rounded mb-4">
                        <p>"The variety of gift articles and greeting cards is amazing! Online ordering is super
                            convenient and delivery was timely."</p>
                        <div class="feedback-author mt-3 d-flex align-items-center">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSByVjBTwRINSOePwmji3EYb_8pNugi8IYQsw&s"
                                alt="user" class="rounded-circle me-3" width="50">
                            <div>
                                <h5>Sarah Johnson</h5>
                                <span>Regular Customer</span>
                            </div>
                        </div>
                    </div>
                    <!-- Feedback Item 2 -->
                    <div class="feedback-item p-4 bg-white shadow-sm rounded mb-4">
                        <p>"Easy to navigate website. Placed my order for hand bags and wallets from home and received
                            it within two days. Excellent service!"</p>
                        <div class="feedback-author mt-3 d-flex align-items-center">
                            <img src="https://static.vecteezy.com/system/resources/thumbnails/000/439/863/small_2x/Basic_Ui__28186_29.jpg"
                                alt="user" class="rounded-circle me-3" width="50">
                            <div>
                                <h5>Michael Smith</h5>
                                <span>Author</span>
                            </div>
                        </div>
                    </div>
                    <!-- Feedback Item 3 -->
                    <div class="feedback-item p-4 bg-white shadow-sm rounded mb-4">
                        <p>"Customer support is top-notch! They helped me track my order and answered all my questions
                            patiently."</p>
                        <div class="feedback-author mt-3 d-flex align-items-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/219/219969.png" alt="user"
                                class="rounded-circle me-3" width="50">
                            <div>
                                <h5>Emily Davis</h5>
                                <span>Book Enthusiast</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feedback Form Column -->
                <div class="col-lg-6 wow animate__animated animate__fadeInRight" data-wow-delay=".5s"
                    data-wow-offset="200">
                    <div class="feedback-form p-5 bg-white shadow-sm rounded">
                        <h4 class="mb-4">Send Us Your Feedback</h4>
                        <form action="save_feedback.php" method="post">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Enter your name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Enter your email" required>
                            </div>
                            <div class="mb-3">
                                <label for="feedback" class="form-label">Your Feedback</label>
                                <textarea class="form-control" id="feedback" name="feedback" rows="5"
                                    placeholder="Tell us about your experience" required></textarea>
                            </div>
                            <button type="submit" class="theme-btn w-100">
                                Submit Feedback <i class="fa-solid fa-paper-plane"></i>
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Feedback & Feedback Form Section End -->

    <!-- WOW.js + Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
    <script>
        new WOW({
            boxClass: 'wow',
            animateClass: 'animate__animated',
            offset: 100,
            mobile: true,
            live: true
        }).init();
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

</html>