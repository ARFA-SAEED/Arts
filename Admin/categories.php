<?php
session_start();
include("./Connection.php");

// ✅ Only Admin Access
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['user_role']) != 'admin') {
  header("Location: ../Admin_Login_Register/Login.php");
  exit;
}

$message = "";

// ----------------------------
// Add Category
// ----------------------------
if (isset($_POST['add'])) {
  $name = $conn->real_escape_string($_POST['name']);
  $desc = $conn->real_escape_string($_POST['description']);

  $imageName = null;

  if (!empty($_FILES['image']['name'])) {
    $targetDir = "../uploads/categories/"; // folder for images
    if (!is_dir($targetDir)) {
      mkdir($targetDir, 0777, true);
    }

    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $targetDir . $imageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
      $imageName = null; // fallback if upload fails
    }
  }

  if ($conn->query("INSERT INTO categories (name, description, image) VALUES ('$name', '$desc', '$imageName')")) {
    $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    ✅ Category added successfully
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
  } else {
    $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    ⚠️ Error adding category: " . $conn->error . "
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
  }
}

// ----------------------------
// Delete Category
// ----------------------------
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);

  if ($conn->query("DELETE FROM categories WHERE category_id=$id")) {
    $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    🗑️ Category deleted successfully
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
  } else {
    $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    ⚠️ Error deleting category: " . $conn->error . "
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
  }
}

// ----------------------------
// Search Categories
// ----------------------------
$search = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
  $search = $conn->real_escape_string($_GET['search']);
  $sql = "SELECT * FROM categories 
          WHERE name LIKE '%$search%' OR description LIKE '%$search%' 
          ORDER BY category_id ASC";
} else {
  $sql = "SELECT * FROM categories ORDER BY category_id ASC";
}
$result = $conn->query($sql);

// Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>

<?php include('header.php'); ?>
<?php include('Sidebar.php'); ?>

<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📂 Manage Categories</h2>
  </div>

  <!-- Show Messages -->
  <?php if (!empty($message))
    echo $message; ?>

  <!-- Add Category Form -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-primary text-white">Add New Category</div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Category Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Category Image</label>
          <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" name="add" class="btn btn-success">Add Category</button>
      </form>
    </div>
  </div>

  <!-- 🔍 Search Form (Top of Category List) -->
  <div class="mb-3">
    <form method="get" class="d-flex" style="gap:10px;">
      <input type="text" name="search" class="form-control" placeholder="Search by Name or Description"
        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
      <button type="submit" class="btn btn-primary">Search</button>
      <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary">Reset</a>
    </form>
  </div>

  <!-- Category List -->
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">Category List</div>
    <div class="card-body">
      <table class="table table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Image</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>" . $row['category_id'] . "</td>
                      <td>" . $row['name'] . "</td>
                      <td>" . $row['description'] . "</td>
                      <td>";
              if (!empty($row['image'])) {
                echo "<img src='../Customer/Customer_theme/assets/img/Categories/" . $row['image'] . "' width='60' height='60' style='object-fit:cover;border-radius:6px;'>";
              } else {
                echo "—";
              }
              echo "</td>
                      <td>
                        <a href='?delete=" . $row['category_id'] . "' class='btn btn-danger btn-sm' 
                        onclick=\"return confirm('Delete this category?')\">Delete</a>
                      </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='5' class='text-center'>No categories found</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Bootstrap 5 JS for alert dismiss -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Auto-close alerts after 5 seconds -->
<script>
  setTimeout(() => {
    const alertNode = document.querySelector('.alert');
    if (alertNode) {
      const alert = bootstrap.Alert.getOrCreateInstance(alertNode);
      alert.close();
    }
  }, 5000);
</script>

<?php include('footer.php'); ?>