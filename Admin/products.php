<?php
session_start();
include("Connection.php");
$message = '';

// ---------------------
// Handle Delete Product
// ---------------------
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    // Get image name
    $stmt = $conn->prepare("SELECT image FROM products WHERE product_id = ?");
    $stmt->bind_param("s", $delete_id);
    $stmt->execute();
    $stmt->bind_result($imgName);
    $stmt->fetch();
    $stmt->close();

    // Delete product
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("s", $delete_id);
    if ($stmt->execute()) {
        if (!empty($imgName)) {
            $imgPath = "../uploads/" . $imgName;
            if (file_exists($imgPath))
                unlink($imgPath);
        }
        $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                        Product deleted successfully!
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    } else {
        $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                        Delete failed: " . $stmt->error . "
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    }
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ---------------------
// Handle Add Product
// ---------------------
if (isset($_POST['add'])) {
    $product_code = $_POST['product_code'];
    $product_number = $_POST['product_number'];
    $id = $product_code . $product_number;
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $warranty = $_POST['warranty'];
    $desc = $_POST['description'];

    if (empty($category_id)) {
        $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                        Please select a valid category.
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    } else {
        // Handle image upload
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $image = $_FILES['image']['name'];
            $target = "../uploads/" . basename($image);
            if (!file_exists("../uploads/"))
                mkdir("../uploads/");
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }

        $stmt = $conn->prepare("INSERT INTO products 
            (product_id, category_id, name, description, price, stock, warranty, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissdiss", $id, $category_id, $name, $desc, $price, $stock, $warranty, $image);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                            Product added successfully!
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
}
?>

<?php include('header.php'); ?>
<?php include('Sidebar.php'); ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🛒 Manage Products</h2>
    </div>

    <?php if ($message)
        echo $message; ?>

    <!-- Add Product Form -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">Add New Product</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Product Code</label>
                        <input type="text" id="product_code" name="product_code" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Product Number</label>
                        <input type="text" id="product_number" name="product_number" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            <?php
                            $cats = $conn->query("SELECT * FROM categories");
                            if ($cats) {
                                while ($c = $cats->fetch_assoc()) {
                                    echo "<option value='" . $c['category_id'] . "'>" . $c['name'] . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Warranty</label>
                        <input type="text" name="warranty" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                </div>
                <button type="submit" name="add" class="btn btn-success mt-3">Add Product</button>
            </form>
        </div>
    </div>

    <!-- Search Form -->
    <div class="mb-3">
        <form method="get" class="d-flex" style="gap:10px;">
            <input type="text" name="search" class="form-control" placeholder="Search by Product ID or Name"
                value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <!-- Product List -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">Product List</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Warranty</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
                    if (!empty($search)) {
                        $stmt = $conn->prepare("SELECT p.*, c.name as category_name 
                                                FROM products p 
                                                LEFT JOIN categories c ON p.category_id = c.category_id 
                                                WHERE p.product_id LIKE CONCAT('%', ?, '%') 
                                                   OR p.name LIKE CONCAT('%', ?, '%')
                                                ORDER BY p.product_id ASC");
                        $stmt->bind_param("ss", $search, $search);
                        $stmt->execute();
                        $result = $stmt->get_result();
                    } else {
                        $result = $conn->query("SELECT p.*, c.name as category_name 
                                                FROM products p 
                                                LEFT JOIN categories c ON p.category_id = c.category_id 
                                                ORDER BY p.product_id DESC");
                    }

                    if ($result) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['product_id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['category_name']}</td>
                                    <td>Rs " . number_format($row['price'], 0) . "</td>
                                    <td>{$row['stock']}</td>
                                    <td>{$row['warranty']}</td>
                                    <td>" . htmlspecialchars($row['description']) . "</td>
                                    <td>";
                            if ($row['image'])
                                echo "<img src='../uploads/{$row['image']}' width='50'>";
                            echo "</td>
                                    <td>
                                        <a href='?delete={$row['product_id']}' class='btn btn-danger btn-sm' 
                                        onclick=\"return confirm('Delete this product?')\">Delete</a>
                                    </td>
                                </tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS: Generate Product Code & Number -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const categorySelect = document.getElementById("category_id");
        const productCodeInput = document.getElementById("product_code");
        const productNumberInput = document.getElementById("product_number");

        categorySelect.addEventListener("change", function () {
            const selectedText = this.options[this.selectedIndex].text.toLowerCase().trim();
            let productCode = "";

            switch (selectedText) {
                case "arts": productCode = "10"; break;
                case "gift articles": productCode = "11"; break;
                case "greeting cards": productCode = "12"; break;
                case "dolls": productCode = "13"; break;
                case "files": productCode = "14"; break;
                case "hand bags": productCode = "15"; break;
                case "wallets": productCode = "16"; break;
                case "beauty products": productCode = "17"; break;
                case "stationery": productCode = "18"; break;
                default: productCode = "99";
            }

            const productNumber = Math.floor(10000 + Math.random() * 90000);
            productCodeInput.value = productCode;
            productNumberInput.value = productNumber;
        });
    });
</script>