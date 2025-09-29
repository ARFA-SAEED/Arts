<?php
session_start();
include("../Admin/Connection.php");

// ✅ Access check: only Admin or Employee
if (
    !isset($_SESSION['user_id']) ||
    (strtolower($_SESSION['user_role']) != 'admin' && strtolower($_SESSION['user_role']) != 'employee')
) {
    header("Location: ../Admin_Login_Register/Login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = null; // Initialize as null to avoid alerts on page reload

if (isset($_POST['change_password'])) {
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Check if new password and confirm password match
    if ($new_password !== $confirm_password) {
        $message = "<div class='alert alert-danger alert-dismissible fade show'>
                        <i class='bi bi-x-circle'></i> New password and confirm password do not match.
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>";
    } else {
        // Fetch current password for logged-in user
        $stmt = $conn->prepare("SELECT User_password FROM users WHERE User_id = ?");
        if (!$stmt)
            die("Prepare failed (SELECT): " . $conn->error);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($hashed_password);
        $stmt->fetch();
        $stmt->close();

        // Verify current password
        if ($hashed_password && password_verify($current_password, $hashed_password)) {
            $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);

            // Update password for this user only
            $stmt = $conn->prepare("UPDATE users SET User_password=? WHERE User_id=?");
            if (!$stmt)
                die("Prepare failed (UPDATE): " . $conn->error);
            $stmt->bind_param("si", $new_hashed, $user_id);
            $stmt->execute();
            $stmt->close();

            $message = "<div class='alert alert-success alert-dismissible fade show'>
                            <i class='bi bi-check-circle'></i> Password updated successfully.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
        } else {
            $message = "<div class='alert alert-danger alert-dismissible fade show'>
                            <i class='bi bi-x-circle'></i> Current password is incorrect.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
        }
    }
}
?>

<?php include('../Admin/header.php'); ?>
<?php include('../Admin/sidebar.php'); ?>

<div class="main-contentt container py-5 d-flex justify-content-center">
    <div class="w-100" style="max-width: 1200px;"> <!-- Increased width -->
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-shield-lock"></i> Change Password</h4>
            </div>
            <div class="card-body">
                <!-- Show message only after form submission -->
                <?php if ($message !== null)
                    echo $message; ?>

                <form method="post" onsubmit="return validateForm();">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" id="current_password" class="form-control"
                            placeholder="Enter current password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" id="new_password" class="form-control"
                            placeholder="Enter new password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                            placeholder="Confirm new password" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-success w-100">
                        <i class="bi bi-shield-lock"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<?php include('../Admin/footer.php'); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>