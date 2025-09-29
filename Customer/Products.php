<?php
include("Connection.php");

// Show alert if exists
if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    echo '<div class="alert alert-' . htmlspecialchars($alert['type']) . ' alert-dismissible fade show" role="alert">'
        . htmlspecialchars($alert['message']) .
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    unset($_SESSION['alert']);
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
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

    $_SESSION['alert'] = ["type" => "success", "message" => "Product added to cart!"];
    header("Location: shop-cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arts Products</title>
    <!-- Favicons -->
    <link rel="shortcut icon" href="Customer_theme/img/favicon.png" type="image/png">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="Customer_theme/assets/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="Customer_theme/assets/css/all.min.css">
    <!-- Other Plugins CSS -->
    <link rel="stylesheet" href="Customer_theme/assets/css/animate.css">
    <link rel="stylesheet" href="Customer_theme/assets/css/magnific-popup.css">
    <link rel="stylesheet" href="Customer_theme/assets/css/meanmenu.css">
    <link rel="stylesheet" href="Customer_theme/assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="Customer_theme/assets/css/nice-select.css">
    <link rel="stylesheet" href="Customer_theme/assets/css/icomoon.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="Customer_theme/assets/css/main.css">

    <style>
        .search-wrapper {
            position: relative;
            width: 60%;
            max-width: 500px;
            margin: auto;
            margin-bottom: 30px;
        }

        .search-bar {
            width: 100%;
            padding: 12px 45px 12px 15px;
            font-size: 16px;
            border: 2px solid #ccc;
            border-radius: 8px;
            outline: none;
        }

        .search-bar:focus {
            border-color: #ff6600;
            box-shadow: 0 0 8px rgba(255, 102, 0, 0.3);
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            font-size: 18px;
            pointer-events: none;
        }

        .filter-btn {
            padding: 8px 18px;
            margin: 5px;
            border: 1px solid var(--theme);
            background-color: var(--theme);
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background-color: #f78337ff;
            border-color: #ff6600;
        }

        .quantity-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .quantity-btn {
            padding: 5px 10px;
            border: 1px solid #ff6600;
            background-color: #ff6600;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .quantity-btn:hover {
            background-color: #f78337ff;
            border-color: #f78337ff;
        }

        .quantity-number {
            font-weight: bold;
            min-width: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="breadcrumb-wrapper">
        <div class="container">
            <div class="page-heading">
                <h1>Arts Products</h1>
                <ul class="breadcrumb-items">
                    <li><a href="index.php">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Products</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="product-section section-padding pt-0">
        <div class="container">

            <!-- Category Filters -->
            <div class="text-center" style="margin-top: 50px;">
                <button class="filter-btn active" data-filter="*">All</button>
                <?php
                $catQuery = "SELECT * FROM categories ORDER BY name ASC";
                $catResult = mysqli_query($conn, $catQuery);
                while ($cat = mysqli_fetch_assoc($catResult)) {
                    $catClass = strtolower(preg_replace('/[^a-zA-Z0-9]/', '-', $cat['name']));
                    echo "<button class='filter-btn' data-filter='." . $catClass . "'>" . htmlspecialchars($cat['name']) . "</button>";
                }
                ?>
            </div>

            <!-- Products Grid -->
            <div class="row g-4 product-grid">
                <?php
                $query = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY RAND()";
                $result = mysqli_query($conn, $query);
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $catClass = strtolower(preg_replace('/[^a-zA-Z0-9]/', '-', $row['category_name']));
                        $product_id = $row['product_id'];
                        $in_cart = isset($_SESSION['cart'][$product_id]);
                        ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 product-card <?php echo $catClass; ?>">
                            <div class="shop-box-items style-2 shadow-sm p-3">
                                <div class="book-thumb center mb-3">
                                    <a href="product-detail.php?id=<?php echo $row['product_id']; ?>">
                                        <img src="Customer_theme/assets/img/products/<?php echo !empty($row['image']) ? $row['image'] : 'default.png'; ?>"
                                            alt="<?php echo htmlspecialchars($row['name']); ?>"
                                            style="max-width:100%; height:auto;">
                                    </a>
                                </div>
                                <div class="shop-content">
                                    <h3 class="product-title" style="font-size:1.1rem; font-weight:600;">
                                        <?php echo htmlspecialchars($row['name']); ?>
                                    </h3>
                                    <?php if (!empty($row['description'])): ?>
                                        <p class="product-desc" style="font-size:13px; color:#555;">
                                            <?php echo substr(htmlspecialchars($row['description']), 0, 60) . '...'; ?>
                                        </p>
                                    <?php endif; ?>
                                    <ul class="price-list list-unstyled mb-3">
                                        <li style="font-weight:bold;">Rs <?php echo number_format($row['price'], 0); ?></li>
                                    </ul>
                                </div>
                                <div class="shop-button">
                                    <?php if ($in_cart): ?>
                                        <div class="quantity-wrapper" data-product-id="<?php echo $product_id; ?>">
                                            <button class="quantity-btn decrement">-</button>
                                            <span
                                                class="quantity-number"><?php echo $_SESSION['cart'][$product_id]['quantity']; ?></span>
                                            <button class="quantity-btn increment">+</button>
                                        </div>
                                    <?php else: ?>
                                        <form method="post" class="add-to-cart-form">
                                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                            <input type="hidden" name="product_name"
                                                value="<?php echo htmlspecialchars($row['name']); ?>">
                                            <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                                            <input type="hidden" name="image" value="<?php echo $row['image']; ?>">
                                            <button type="submit" name="add_to_cart" class="theme-btn add-to-cart-btn">
                                                <i class="fa-solid fa-basket-shopping"></i> Add To Cart
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p class='text-center'>No products available right now.</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <?php include("./footer.php"); ?>

    <script src="./Customer_theme/assets/js/ajax.mail.js"></script>
    <script src="./Customer_theme/assets/js/jquery-3.7.1.min.js"></script>
    <script src="./Customer_theme/assets/js/viewport.jquery.js"></script>
    <script src="./Customer_theme/assets/js/bootstrap.bundle.min.js"></script>
    <script src="./Customer_theme/assets/js/jquery.nice-select.min.js"></script>
    <script src="./Customer_theme/assets/js/jquery.waypoints.js"></script>
    <script src="./Customer_theme/assets/js/jquery.counterup.min.js"></script>
    <script src="./Customer_theme/assets/js/swiper-bundle.min.js"></script>
    <script src="./Customer_theme/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="./Customer_theme/assets/js/jquery.meanmenu.min.js"></script>
    <script src="./Customer_theme/assets/js/wow.min.js"></script>
    <script src="./Customer_theme/assets/js/gsap.min.js"></script>
    <script src="./Customer_theme/assets/js/main.js"></script>
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <script src="https://unpkg.com/imagesloaded@4/imagesloaded.pkgd.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var grid = document.querySelector('.product-grid');
            imagesLoaded(grid, function () {
                var iso = new Isotope(grid, {
                    itemSelector: '.product-card',
                    layoutMode: 'fitRows',
                    transitionDuration: '0.4s'
                });

                let currentCategoryFilter = '*';
                let currentSearchFilter = '';

                // Category Buttons
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                        this.classList.add('active');
                        currentCategoryFilter = this.getAttribute('data-filter');
                        filterItems();
                    });
                });

                // Search Filter
                document.getElementById('productSearch').addEventListener('keyup', function () {
                    currentSearchFilter = this.value.toLowerCase().trim();
                    filterItems();
                });

                function filterItems() {
                    iso.arrange({
                        filter: function (itemElem) {
                            // Category filter
                            let isCategoryMatch = currentCategoryFilter === '*' || itemElem.classList.contains(currentCategoryFilter.replace('.', ''));

                            // Search filter
                            let title = itemElem.querySelector('.product-title').innerText.toLowerCase();
                            let desc = itemElem.querySelector('.product-desc') ? itemElem.querySelector('.product-desc').innerText.toLowerCase() : "";
                            let isSearchMatch = title.includes(currentSearchFilter) || desc.includes(currentSearchFilter);

                            return isCategoryMatch && isSearchMatch;
                        }
                    });
                }

                // Quantity Buttons
                document.querySelectorAll('.quantity-wrapper').forEach(wrapper => {
                    let productId = wrapper.dataset.productId;
                    wrapper.querySelector('.increment').addEventListener('click', function () { updateCart(productId, 1, wrapper); });
                    wrapper.querySelector('.decrement').addEventListener('click', function () { updateCart(productId, -1, wrapper); });
                });

                function updateCart(productId, change, wrapper) {
                    fetch('update_cart.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `product_id=${productId}&change=${change}`
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.quantity > 0) {
                                wrapper.querySelector('.quantity-number').innerText = data.quantity;
                            } else {
                                location.reload(); // reload page to show Add to Cart button
                            }
                        });
                }

                // Auto-hide alert
                setTimeout(() => {
                    const alert = document.querySelector('.alert');
                    if (alert) { alert.classList.remove('show'); alert.remove(); }
                }, 4000);
            });
        });
    </script>

</body>

</html>