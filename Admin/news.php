<?php
session_start();
include("Connection.php");
$message = "";

// ---------------------
// Handle Delete News
// ---------------------
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    $stmt = $conn->prepare("SELECT image FROM news WHERE news_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->bind_result($imgName);
        $stmt->fetch();
        $stmt->close();

        $stmt = $conn->prepare("DELETE FROM news WHERE news_id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            if (!empty($imgName)) {
                $imgPath = "../uploads/news/" . $imgName;
                if (file_exists($imgPath)) {
                    unlink($imgPath);
                }
            }
            $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                            News deleted successfully!
                            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                        </div>";
        } else {
            $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            Delete failed: " . $stmt->error . "
                            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                        </div>";
        }
        $stmt->close();
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ---------------------
// Handle Add News
// ---------------------
if (isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $date = trim($_POST['date']);
    $image = null;

    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']);
        $targetDir = "../uploads/news/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $target = $targetDir . $image;

        $fileInfo = pathinfo($image);
        $filename = $fileInfo['filename'];
        $extension = isset($fileInfo['extension']) ? "." . $fileInfo['extension'] : "";
        $counter = 1;

        while (file_exists($target)) {
            $image = $filename . "_" . $counter . $extension;
            $target = $targetDir . $image;
            $counter++;
        }

        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $stmt = $conn->prepare("INSERT INTO news (title, description, image, created_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $description, $image, $date);
    if ($stmt->execute()) {
        $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                        News added successfully!
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    } else {
        $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                        Insert failed: " . $stmt->error . "
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    }
    $stmt->close();
}
?>

<?php include('header.php'); ?>
<?php include('Sidebar.php'); ?>

<div class="container py-4">
    <h2>📰 Manage News</h2>
    <?= $message ?>

    <!-- Add News Form -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Add News</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <button type="submit" name="add" class="btn btn-success">Add News</button>
            </form>
        </div>
    </div>

    <!-- Search Form -->
    <div class="mb-3">
        <form method="get" class="d-flex" style="gap:10px;">
            <input type="text" name="search" class="form-control" placeholder="Search by Title or Description"
                value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <!-- News List -->
    <div class="card">
        <div class="card-header bg-dark text-white">News List</div>
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
                    if (!empty($search)) {
                        $stmt = $conn->prepare("SELECT * FROM news 
                                                WHERE title LIKE CONCAT('%', ?, '%') 
                                                   OR description LIKE CONCAT('%', ?, '%')
                                                ORDER BY news_id ASC");
                        $stmt->bind_param("ss", $search, $search);
                        $stmt->execute();
                        $result = $stmt->get_result();
                    } else {
                        $result = $conn->query("SELECT * FROM news ORDER BY news_id ASC");
                    }

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['news_id']}</td>
                                    <td>" . htmlspecialchars($row['title']) . "</td>
                                    <td>{$row['created_at']}</td>
                                    <td>" . substr(strip_tags($row['description']), 0, 50) . "...</td>
                                    <td>";
                            if (!empty($row['image'])) {
                                echo "<img src='../uploads/news/" . htmlspecialchars($row['image']) . "' width='50'>";
                            }
                            echo "</td>
                                    <td>
                                        <a href='?delete={$row['news_id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Delete this news?')\">Delete</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No news found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include('footer.php'); ?>