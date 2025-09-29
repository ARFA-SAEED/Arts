<?php
session_start();
include("./Connection.php");

// ✅ Only Admin Access
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['user_role']) != 'admin') {
  header("Location: ../Admin_Login_Register/Login.php");
  exit;
}

// ---------------------------
// Add FAQ
// ---------------------------
if (isset($_POST['add'])) {
  $question = $_POST['question'];
  $answer = $_POST['answer'];

  $stmt = $conn->prepare("INSERT INTO faq (question, answer) VALUES (?, ?)");
  $stmt->bind_param("ss", $question, $answer);
  $stmt->execute();
  $stmt->close();

  header("Location: " . $_SERVER['PHP_SELF']); // redirect to prevent resubmission
  exit;
}

// ---------------------------
// Delete FAQ
// ---------------------------
if (isset($_GET['delete'])) {
  $fid = intval($_GET['delete']);
  $stmt = $conn->prepare("DELETE FROM faq WHERE id=?");
  $stmt->bind_param("i", $fid);
  $stmt->execute();
  $stmt->close();

  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// ---------------------------
// Fetch FAQs (with optional search)
// ---------------------------
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$faqs = [];

if (!empty($search)) {
  $stmt = $conn->prepare("
        SELECT * FROM faq 
        WHERE question LIKE CONCAT('%', ?, '%') OR answer LIKE CONCAT('%', ?, '%') 
        ORDER BY id DESC
    ");
  if (!$stmt)
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
  $stmt->bind_param("ss", $search, $search);
  $stmt->execute();
  $res = $stmt->get_result();
  while ($row = $res->fetch_assoc()) {
    $faqs[] = $row;
  }
  $stmt->close();
} else {
  // No search → fetch all
  $res = $conn->query("SELECT * FROM faq ORDER BY id ASC");
  if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
      $faqs[] = $row;
    }
  }
}
?>

<?php include('header.php'); ?>
<?php include('Sidebar.php'); ?>

<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>❓ Manage FAQs</h2>
  </div>

  <!-- Add FAQ Form -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-primary text-white">Add New FAQ</div>
    <div class="card-body">
      <form method="post" novalidate>
        <div class="mb-3">
          <label for="question" class="form-label">Question</label>
          <input type="text" id="question" name="question" class="form-control" required />
        </div>
        <div class="mb-3">
          <label for="answer" class="form-label">Answer</label>
          <textarea id="answer" name="answer" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" name="add" class="btn btn-success">Add FAQ</button>
      </form>
    </div>
  </div>

  <!-- Search Form -->
  <div class="mb-3">
    <form method="get" class="d-flex" style="gap:10px;">
      <input type="text" name="search" class="form-control" placeholder="Search by Question or Answer"
        value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary">Search</button>
      <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Reset</a>
    </form>
  </div>

  <!-- FAQ Table -->
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">FAQ List</div>
    <div class="card-body table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Question</th>
            <th>Answer</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($faqs) > 0): ?>
            <?php foreach ($faqs as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['question']) ?></td>
                <td><?= htmlspecialchars($row['answer']) ?></td>
                <td>
                  <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete this FAQ?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" class="text-center">No FAQs found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>