<?php
session_start();
include("./Connection.php");

// ✅ Only Admin Access
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['user_role']) != 'admin') {
    header("Location: ../Admin_Login_Register/Login.php");
    exit;
}

// ---------------------------
// Delete Contact Detail
// ---------------------------
if (isset($_GET['delete'])) {
    $cid = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contact_details WHERE id=?");
    $stmt->bind_param("i", $cid);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ---------------------------
// Fetch Contact Details (with optional search)
// ---------------------------
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$contacts = [];

if (!empty($search)) {
    $stmt = $conn->prepare("
        SELECT id, name, email, message, created_at
        FROM contact_details
        WHERE name LIKE CONCAT('%', ?, '%') 
           OR email LIKE CONCAT('%', ?, '%') 
           OR message LIKE CONCAT('%', ?, '%')
        ORDER BY created_at DESC
    ");
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $contacts[] = $row;
    }
    $stmt->close();
} else {
    $sql = "SELECT id, name, email, message, created_at FROM contact_details ORDER BY created_at DESC";
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $contacts[] = $row;
        }
    }
}
?>

<?php include('header.php'); ?>
<?php include('Sidebar.php'); ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Contact Details</h2>
    </div>

    <!-- Search Form -->
    <div class="mb-3">
        <form method="get" class="d-flex" style="gap:10px;">
            <input type="text" name="search" class="form-control" placeholder="Search by Name, Email, or Message"
                value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <!-- Contact Details Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">Contact Details List</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($contacts) > 0): ?>
                        <?php foreach ($contacts as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['message']) ?></td>
                                <td><?= htmlspecialchars($row['created_at']) ?></td>
                                <td>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this contact detail?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No contact details found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>