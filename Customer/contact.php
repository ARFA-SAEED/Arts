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

    <title>Arts | Contact_us</title>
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
    <!-- Contact Section Start -->
    <section class="contact-section fix section-padding">
        <div class="container">
            <div class="contact-wrapper">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4">
                        <div class="contact-left-items">
                            <div class="contact-info-area-2">
                                <div class="contact-info-items mb-4">
                                    <div class="icon">
                                        <i class="icon-icon-10"></i>
                                    </div>
                                    <div class="content">
                                        <p>Call Us 7/24</p>
                                        <h3>
                                            <a>+92 3165637991</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="contact-info-items mb-4">
                                    <div class="icon">
                                        <i class="icon-icon-11"></i>
                                    </div>
                                    <div class="content">
                                        <p>Contact Email</p>
                                        <h3>
                                            <a href="mailto:example@gmail.com"
                                                style="font-size:18px">artsonlineshoppingcart@gmail.com</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="contact-info-items border-none">
                                    <div class="icon">
                                        <i class="icon-icon-12"></i>
                                    </div>
                                    <div class="content">
                                        <p>Location</p>
                                        <h3>
                                            Shah Faisal , Malir , Karachi.
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="video-image">
                                <img src="Customer_theme/assets/img/contact.jpg" height="400" alt="img">

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="contact-content">
                            <h2>Get in touch with us</h2>
                            <p>
                                At Arts Stationery Shop, we're here to assist you with any questions or concerns.
                                Whether you need information about our products, assistance with your order, or have a
                                special request, our friendly team is ready to help. Reach out to us today, and let's
                                make your shopping experience delightful!</p>
                            <form action="save_contact.php" id="contact-form" method="POST" class="contact-form-items">
                                <div class="row g-4">
                                    <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                                        <div class="form-clt">
                                            <span>Name:</span>
                                            <input type="text" name="name" id="name" required
                                                placeholder="Enter your name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 wow fadeInUp" data-wow-delay=".5s">
                                        <div class="form-clt">
                                            <span>Email:</span>
                                            <input type="email" name="email" id="email123" required
                                                placeholder="Enter your email">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 wow fadeInUp" data-wow-delay=".7s">
                                        <div class="form-clt">
                                            <span>Message:</span>
                                            <textarea name="message" id="message"
                                                placeholder="Enter your message"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 wow fadeInUp" data-wow-delay=".9s">
                                        <button type="submit" class="theme-btn">
                                            Send Message <i class="fa-solid fa-arrow-right-long"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--<< Map Section Start >>-->
    <div class="map-section" style="width:1580px; margin-left: 100px;margin-bottom:100px">
        <div class="map-items">
            <div class="googpemap">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6678.7619084840835!2d144.9618311901502!3d-37.81450084255415!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642b4758afc1d%3A0x3119cc820fdfc62e!2sEnvato!5e0!3m2!1sen!2sbd!4v1641984054261!5m2!1sen!2sbd"
                    style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>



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