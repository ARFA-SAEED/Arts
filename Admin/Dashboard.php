<?php
session_start();
include("./Connection.php");

// ✅ Only Admin Access
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['user_role']) != 'admin') {
  header("Location: ../Admin_Login_Register/Login.php");
  exit;
}

// Get search term
$search = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';

// --------------------
// Get counts from database
// --------------------
$counts = [];

// Categories
$res = $conn->query("SELECT COUNT(*) AS total FROM categories");
$row = $res->fetch_assoc();
$counts['Categories'] = $row['total'];

// Products
$res = $conn->query("SELECT COUNT(*) AS total FROM products");
$row = $res->fetch_assoc();
$counts['Products'] = $row['total'];

// Orders
$res = $conn->query("SELECT COUNT(*) AS total FROM orders");
$row = $res->fetch_assoc();
$counts['Orders'] = $row['total'];

// Employees
$res = $conn->query("SELECT COUNT(*) AS total FROM users WHERE user_role='Employee'");
$row = $res->fetch_assoc();
$counts['Employees'] = $row['total'];

// Feedback
$res = $conn->query("SELECT COUNT(*) AS total FROM feedback");
$row = $res->fetch_assoc();
$counts['Feedback'] = $row['total'];

// FAQ
$res = $conn->query("SELECT COUNT(*) AS total FROM faq");
$row = $res->fetch_assoc();
$counts['FAQ'] = $row['total'];

// Customers
$res = $conn->query("SELECT COUNT(*) AS total FROM users WHERE user_role='Customer'");
$row = $res->fetch_assoc();
$counts['Customers'] = $row['total'];

// Contact Info
$res = $conn->query("SELECT COUNT(*) AS total FROM contact_info");
$counts['ContactInfo'] = $row['total'];

// ✅ News (Fix Applied)
$res = $conn->query("SELECT COUNT(*) AS total FROM news");
$row = $res->fetch_assoc();
$counts['News'] = $row['total'];

// --------------------
// Dashboard Cards Definition
// --------------------
$dashboardCards = [
  [
    'title' => 'Categories',
    'icon' => 'bi-folder2-open',
    'description' => 'Manage product categories',
    'link' => 'categories.php',
    'count' => $counts['Categories']
  ],
  [
    'title' => 'Products',
    'icon' => 'bi-box-seam',
    'description' => 'Manage store products',
    'link' => 'products.php',
    'count' => $counts['Products']
  ],
  [
    'title' => 'Orders',
    'icon' => 'bi-truck',
    'description' => 'View and manage orders',
    'link' => 'orders.php',
    'count' => $counts['Orders']
  ],
  [
    'title' => 'Employees',
    'icon' => 'bi-person-vcard',
    'description' => 'Manage employee accounts',
    'link' => 'employees.php',
    'count' => $counts['Employees']
  ],
  [
    'title' => 'Feedback',
    'icon' => 'bi-chat-square-text',
    'description' => 'Read customer feedback',
    'link' => 'feedback.php',
    'count' => $counts['Feedback']
  ],
  [
    'title' => 'Customers',
    'icon' => 'bi-people',
    'description' => 'View all registered customers',
    'link' => 'customers.php',
    'count' => $counts['Customers']
  ],
  [
    'title' => 'FAQ',
    'icon' => 'bi-question-circle',
    'description' => 'Manage Frequently Asked Questions',
    'link' => 'FAQ.php',
    'count' => $counts['FAQ']
  ],
  [
    'title' => 'News',
    'icon' => 'bi-broadcast',
    'description' => 'View and manage news',
    'link' => 'news.php',
    'count' => $counts['News'] // ✅ Fixed
  ],
  [
    'title' => 'Contact Info',
    'icon' => 'bi-telephone',
    'description' => 'Manage contact information',
    'link' => 'contact_info.php',
    'count' => $counts['ContactInfo']
  ]
];

// --------------------
// Filter cards if search is not empty
// --------------------
$filteredCards = [];
if ($search !== '') {
  foreach ($dashboardCards as $card) {
    if (strpos(strtolower($card['title']), $search) !== false) {
      $filteredCards[] = $card;
    }
  }
} else {
  $filteredCards = $dashboardCards; // Show all if no search
}
?>

<?php include('header.php'); ?>
<?php include('sidebar.php'); ?>

<div class="main">
  <div class="dashboard-header text-center mb-4">
    <h2>Admin Dashboard</h2>
    <p><i class="bi bi-person-circle me-2"></i>Welcome back, Admin</p>
  </div>

  <!-- Dashboard Search Form -->
  <div class="row mb-4">
    <div class="col-md-6 offset-md-3">
      <form method="get" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Search dashboard cards..."
          value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="Dashboard.php" class="btn btn-secondary ms-2">Reset</a>
      </form>
    </div>
  </div>

  <!-- Dashboard Cards -->
  <div class="row g-4">
    <?php if (count($filteredCards) > 0): ?>
      <?php foreach ($filteredCards as $card): ?>
        <div class="col-md-4">
          <a href="<?= $card['link'] ?>" class="card text-center p-4 text-decoration-none text-dark d-block">
            <h4 class="text-dark">
              <i class="bi <?= $card['icon'] ?>"></i> <?= $card['title'] ?>
            </h4>
            <h5 class="text-primary mb-2"><?= $card['count'] ?></h5>
            <p><?= $card['description'] ?></p>
          </a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12 text-center">
        <p class="text-muted">No results found for "<?= htmlspecialchars($search) ?>"</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include('footer.php'); ?>