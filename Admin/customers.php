<?php
session_start();
include("./Connection.php");


// 🛡 Prevent back button from showing cached content
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// 🗑 Delete Customer
if (isset($_GET['delete'])) {
  $cid = (int) $_GET['delete'];
  // Only delete if role is 'Customer'
  $conn->query("DELETE FROM users WHERE user_id = $cid AND user_role = 'Customer'");
}
?>
<?php include('header.php'); ?>
<?php include('Sidebar.php'); ?>

<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>👥 Manage Customers</h2>
  </div>

  <!-- Customer List -->
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">Customer List</div>
    <div class="card-body table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>User Role</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          // Fetch only customers
          $query = "SELECT User_id, Username, Email, user_role 
                    FROM users 
                    WHERE user_role = 'Customer' 
                    ORDER BY user_id ASC";
          $result = $conn->query($query);

          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>" . htmlspecialchars($row['User_id']) . "</td>
                      <td>" . htmlspecialchars($row['Username']) . "</td>
                      <td>" . htmlspecialchars($row['Email']) . "</td>
                      <td>" . htmlspecialchars($row['user_role']) . "</td>
                      <td>
                        <a href='?delete=" . intval($row['User_id']) . "' 
                           class='btn btn-danger btn-sm' 
                           onclick=\"return confirm('Are you sure you want to delete this customer?')\">
                           Delete
                        </a>
                      </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='5' class='text-center'>No customers found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include('footer.php'); ?>