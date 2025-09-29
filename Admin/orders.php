<?php
session_start();
include("./Connection.php");

// ✅ Update Order Status
if (isset($_POST['update_status'])) {
  $order_id = $_POST['order_id'];
  $status = $_POST['status'];

  $stmt = $conn->prepare("UPDATE orders SET status=? WHERE order_id=?");
  $stmt->bind_param("si", $status, $order_id);
  $stmt->execute();
  $stmt->close();

  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// ✅ Only Admin and Employee Access
if (!isset($_SESSION['user_id'])) {
  header("Location: ../Admin_Login_Register/Login.php");
  exit;
}

$user_role = strtolower($_SESSION['user_role']);
if ($user_role !== 'admin' && $user_role !== 'employee') {
  header("Location: ../Admin_Login_Register/Login.php");
  exit;
}

// ✅ Delete Order
if (isset($_GET['delete'])) {
  $order_id = (int) $_GET['delete'];
  $conn->query("DELETE FROM orders WHERE order_id = $order_id");
  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// ---------------------------
// Search Orders
// ---------------------------
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$orders = [];

if (!empty($search)) {
  $stmt = $conn->prepare("SELECT * FROM orders 
        WHERE order_id LIKE CONCAT('%', ?, '%') 
        OR order_number LIKE CONCAT('%', ?, '%') 
        OR customer LIKE CONCAT('%', ?, '%') 
        ORDER BY order_date ASC");
  if (!$stmt)
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
  $stmt->bind_param("sss", $search, $search, $search);
  $stmt->execute();
  $res = $stmt->get_result();
  while ($row = $res->fetch_assoc()) {
    $orders[] = $row;
  }
  $stmt->close();
} else {
  $res = $conn->query("SELECT * FROM orders ORDER BY order_date ASC");
  if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
      $orders[] = $row;
    }
  }
}
?>

<?php include('header.php'); ?>
<?php include('Sidebar.php'); ?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📦 Manage Orders</h2>
  </div>

  <!-- Search Form -->
  <div class="mb-3">
    <form method="get" class="d-flex" style="gap:10px;">
      <input type="text" name="search" class="form-control" placeholder="Search by Order ID, Number or Customer"
        value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary">Search</button>
      <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Reset</a>
    </form>
  </div>

  <!-- Orders Table -->
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">Order List</div>
    <div class="card-body table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>Order ID</th>
            <th>Order Number</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Address</th>
            <th>Date</th>
            <th>Delivery Type</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($orders) > 0): ?>
            <?php foreach ($orders as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['order_id']) ?></td>
                <td><?= htmlspecialchars($row['order_number']) ?></td>
                <td><?= htmlspecialchars($row['customer']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= htmlspecialchars($row['order_date']) ?></td>
                <td><?= htmlspecialchars($row['delivery_type']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td>
                  <form method="post" class="d-flex">
                    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                    <select name="status" class="form-select form-select-sm me-2">
                      <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                      <option value="Paid" <?= $row['status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
                      <option value="Dispatched" <?= $row['status'] == 'Dispatched' ? 'selected' : '' ?>>Dispatched</option>
                      <option value="Completed" <?= $row['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                      <option value="Cancelled" <?= $row['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-primary btn-sm me-2">Update</button>
                    <a href="?delete=<?= $row['order_id'] ?>" class="btn btn-danger btn-sm"
                      onclick="return confirm('Are you sure you want to delete this order?')">Delete</a>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="10" class="text-center">No orders found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>