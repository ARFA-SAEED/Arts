<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {

}

// Get user role safely
$user_role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
                <a href="Dashboard.php">
                        <img style="height: 100px;" src="../Customer/Customer_theme/assets/img/logo/Arts logo.png"
                                alt="">
                </a>
                <div class="sidebar-controls">
                        <!-- Toggle Button -->
                        <button class="toggle-btn" onclick="toggleSidebar()" title="Toggle Menu">
                                <i class="bi bi-list"></i>
                        </button>
                </div>
        </div>

        <ul class="nav flex-column mb-0">
                <!-- Admin Menu -->
                <?php if ($user_role === 'Admin'): ?>
                        <li>
                                <a class="nav-link <?= ($current_page == 'Dashboard.php') ? 'active' : '' ?>"
                                        href="Dashboard.php" title="Dashboard">
                                        <i class="bi bi-speedometer2"></i>
                                        <span>Dashboard</span>
                                </a>
                        </li>
                        <li>
                                <a class="nav-link <?= ($current_page == 'categories.php') ? 'active' : '' ?>"
                                        href="categories.php" title="Categories">
                                        <i class="bi bi-folder"></i><span>Categories</span>
                                </a>
                        </li>
                        <li>
                                <a class="nav-link <?= ($current_page == 'products.php') ? 'active' : '' ?>" href="products.php"
                                        title="Products">
                                        <i class="bi bi-box2"></i><span>Products</span>
                                </a>
                        </li>
                        <li>
                                <a class="nav-link <?= ($current_page == 'orders.php') ? 'active' : '' ?>" href="orders.php"
                                        title="Orders">
                                        <i class="bi bi-truck"></i><span>Orders</span>
                                </a>
                        </li>
                        <li>
                                <a class="nav-link <?= ($current_page == 'employees.php') ? 'active' : '' ?>"
                                        href="employees.php" title="Employees">
                                        <i class="bi bi-people-fill"></i><span>Employees</span>
                                </a>
                        </li>

                        <li>
                                <a class="nav-link <?= ($current_page == 'feedback.php') ? 'active' : '' ?>" href="feedback.php"
                                        title="Feedback">
                                        <i class="bi bi-chat-left-text"></i><span>Feedback</span>
                                </a>
                        </li>
                        <li>
                                <a class="nav-link <?= ($current_page == 'customers.php') ? 'active' : '' ?>"
                                        href="customers.php" title="Customers Info">
                                        <i class="bi-person-circle"></i>
                                        <span>Customers</span>
                                </a>
                        </li>


                        <li>
                                <a class="nav-link <?= ($current_page == 'FAQ.php') ? 'active' : '' ?>" href="FAQ.php"
                                        title="FAQ">
                                        <i class="bi bi-info-circle"></i><span>FAQ</span>
                                </a>
                        </li>
                        <li>
                                <a class="nav-link <?= ($current_page == 'news.php') ? 'active' : '' ?>" href="news.php"
                                        title="News">
                                        <i class="bi bi-broadcast"></i>
                                        </i><span>News</span>
                                </a>
                        </li>
                        <li>
                                <a class="nav-link <?= ($current_page == 'contact.php') ? 'active' : '' ?>" href="contact.php"
                                        title="Contact Info">
                                        <i class="bi bi-envelope"></i>
                                        <span>Contact Info</span>
                                </a>
                        </li>

                        <li>
                                <a class="nav-link" href="../Admin_Login_Register/Logout.php" title="Logout">
                                        <i class="bi bi-box-arrow-left"></i><span>Logout</span>
                                </a>
                        </li>
                <?php endif; ?>

                <!-- Employee Menu -->
                <?php if ($user_role === 'Employee'): ?>
                        <li>
                                <a class="nav-link <?= ($current_page == 'orders.php') ? 'active' : '' ?>"
                                        href="../Admin_Employee/orders.php" title="Orders">
                                        <i class="bi bi-truck"></i><span>Orders</span>
                                </a>
                        </li>
                        <li>
                                <a class="nav-link <?= ($current_page == 'change_password.php') ? 'active' : '' ?>"
                                        href="../Employee_Login/change_password.php" title="Change Password">
                                        <i class="bi bi-shield-lock"></i><span>Change Password</span>
                                </a>
                        </li>
                        <li>
                                <a class="nav-link" href="../Employee_Login/Logout.php" title="Logout">
                                        <i class="bi bi-box-arrow-left"></i><span>Logout</span>
                                </a>
                        </li>
                <?php endif; ?>
        </ul>
</nav>

<!-- ✅ Main Content Wrapper -->
<div class="main-content">

</div>