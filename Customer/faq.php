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
    <title>Arts_Faq</title>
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
                <h1>Faqs</h1>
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
                            Faq
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Include database connection
    include 'connection.php'; // yahan aapka connection.php ka path sahi dalein
    
    // Fetch FAQs from DB
    $sql = "SELECT * FROM faq ORDER BY id ASC";
    $result = $conn->query($sql);
    ?>

    <section class="faq-section fix section-padding">
        <div class="container">
            <div class="faq-wrapper">
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-9">
                        <div class="tab-content">
                            <div id="faq-tab" class="tab-pane fade show active" role="tabpanel">
                                <div class="faq-content">
                                    <div class="faq-accordion">
                                        <div class="accordion" id="accordionFAQ">
                                            <?php
                                            if ($result->num_rows > 0) {
                                                $i = 1;
                                                while ($row = $result->fetch_assoc()) {
                                                    $faqId = "faq" . $i;
                                                    ?>
                                                    <div class="accordion-item mb-3">
                                                        <h5 class="accordion-header">
                                                            <button class="accordion-button <?php if ($i > 1)
                                                                echo 'collapsed'; ?>" type="button"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#<?php echo $faqId; ?>"
                                                                aria-expanded="<?php echo ($i == 1) ? 'true' : 'false'; ?>"
                                                                aria-controls="<?php echo $faqId; ?>">
                                                                <?php echo htmlspecialchars($row['question']); ?>
                                                            </button>
                                                        </h5>
                                                        <div id="<?php echo $faqId; ?>" class="accordion-collapse collapse <?php if ($i == 1)
                                                               echo 'show'; ?>" data-bs-parent="#accordionFAQ">
                                                            <div class="accordion-body">
                                                                <?php echo nl2br(htmlspecialchars($row['answer'])); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                    $i++;
                                                }
                                            } else {
                                                echo "<p>No FAQs found.</p>";
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
    <script src="./Customer_theme/assets/js/woyw.min.js"></script>
    <!-- Gsap -->
    <script src="./Customer_theme/assets/js/gsap.min.js"></script>
    <!--<< Main.js >>-->
    <script src="./Customer_theme/assets/js/main.js"></script>
</body>
<Script>
</html >