<?php
session_start();
include("./Connection.php");

// ✅ Only Admin Access
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['user_role']) != 'admin') {
  header("Location: ../Admin_Login_Register/Login.php");
  exit;
}

// ---------------------------
// Add Employee
// ---------------------------
if (isset($_POST['add'])) {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = 'Employee';
  $designation = $_POST['designation'];

  // ✅ Handle Image Upload
  $imgName = null;
  if (isset($_FILES['emp_img']) && $_FILES['emp_img']['error'] == 0) {
    $targetDir = "uploads/employees/";
    if (!is_dir($targetDir)) {
      mkdir($targetDir, 0777, true);
    }
    $imgName = basename($_FILES['emp_img']['name']);
    $targetFile = $targetDir . $imgName;
    move_uploaded_file($_FILES['emp_img']['tmp_name'], $targetFile);
  }

  $stmt = $conn->prepare("INSERT INTO users (Username, Email, User_password, user_role, Employee_Designation, Employee_Img) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssss", $username, $email, $password, $role, $designation, $imgName);
  $stmt->execute();
  $stmt->close();

  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// ---------------------------
// Delete Employee
// ---------------------------
if (isset($_GET['delete'])) {
  $eid = $_GET['delete'];

  // Delete employee image also
  $stmt = $conn->prepare("SELECT Employee_Img FROM users WHERE User_id=? AND user_role='Employee'");
  $stmt->bind_param("i", $eid);
  $stmt->execute();
  $stmt->bind_result($empImg);
  $stmt->fetch();
  $stmt->close();

  if ($empImg && file_exists("uploads/employees/" . $empImg)) {
    unlink("uploads/employees/" . $empImg);
  }

  $stmt = $conn->prepare("DELETE FROM users WHERE User_id=? AND user_role='Employee'");
  $stmt->bind_param("i", $eid);
  $stmt->execute();
  $stmt->close();

  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// ---------------------------
// Search Employees
// ---------------------------
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$employees = [];

if (!empty($search)) {
  $stmt = $conn->prepare("SELECT * FROM users WHERE user_role='Employee' 
      AND (Username LIKE CONCAT('%', ?, '%') 
      OR Email LIKE CONCAT('%', ?, '%') 
      OR Employee_Designation LIKE CONCAT('%', ?, '%'))
      ORDER BY User_id ASC");
  if (!$stmt)
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
  $stmt->bind_param("sss", $search, $search, $search);
  $stmt->execute();
  $res = $stmt->get_result();
  while ($row = $res->fetch_assoc()) {
    $employees[] = $row;
  }
  $stmt->close();
} else {
  $res = $conn->query("SELECT * FROM users WHERE user_role='Employee' ORDER BY User_id ASC");
  if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
      $employees[] = $row;
    }
  }
}
?>

<?php include('header.php'); ?>
<?php include('Sidebar.php'); ?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>👨‍💼 Manage Employees</h2>
  </div>

  <!-- Add Employee Form -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-primary text-white">Add New Employee</div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required />
          </div>
          <div class="col-md-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required />
          </div>
          <div class="col-md-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required />
          </div>
          <div class="col-md-3">
            <label class="form-label">Designation</label>
            <input type="text" name="designation" class="form-control" required />
          </div>
          <div class="col-md-4">
            <label class="form-label">Profile Image</label>
            <input type="file" name="emp_img" class="form-control" accept="image/*" />
          </div>
        </div>
        <button type="submit" name="add" class="btn btn-success mt-3">Add Employee</button>
      </form>
    </div>
  </div>

  <!-- Search Form -->
  <div class="mb-3">
    <form method="get" class="d-flex" style="gap:10px;">
      <input type="text" name="search" class="form-control" placeholder="Search by Username, Email or Designation"
        value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary">Search</button>
      <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Reset</a>
    </form>
  </div>

  <!-- Employee List Table -->
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">Employee List</div>
    <div class="card-body table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Password</th>
            <th>Designation</th>
            <th>Image</th>
            <th>Role</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($employees) > 0): ?>
            <?php foreach ($employees as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['User_id']) ?></td>
                <td><?= htmlspecialchars($row['Username']) ?></td>
                <td><?= htmlspecialchars($row['Email']) ?></td>
                <td><?= htmlspecialchars($row['User_password']) ?></td>
                <td><?= htmlspecialchars($row['Employee_Designation']) ?></td>
                <td>
                  <?php if (!empty($row['Employee_Img'])): ?>
                    <img src="uploads/employees/<?= htmlspecialchars($row['Employee_Img']) ?>" alt="Employee"
                      style="width:50px;height:50px;border-radius:50%;">
                  <?php else: ?>
                    <span class="text-muted">No Image</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['user_role']) ?></td>
                <td>
                  <a href="?delete=<?= $row['User_id'] ?>" class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete this employee?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="text-center">No employees found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>