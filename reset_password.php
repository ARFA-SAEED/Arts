<?php
session_start();
include('./Employee_Login/Connection.php'); // DB connection

$message = '';
$showForm = false;
$token = "";

// Step 1: Check token in GET
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $conn->prepare("SELECT user_id,token, expiry FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $resetData = $result->fetch_assoc();
        $user_id = $resetData['user_id'];
        $showForm = true;
    } else {
        $message = "Invalid or expired token.";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'], $_POST['confirm_password'], $_POST['token'])) {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        // Recheck token
        $stmt = $conn->prepare("SELECT user_id, token, expiry FROM password_resets WHERE token = ? AND expiry > NOW()");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();


        if ($result && $result->num_rows > 0) {
            $resetData = $result->fetch_assoc();
            $user_id = $resetData['user_id'];

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Update password
            $update = $conn->prepare("UPDATE users SET User_password = ? WHERE User_id = ?");
            $update->bind_param("si", $hashedPassword, $user_id);
            $update->execute();

            // Delete token
            $delete = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
            $delete->bind_param("s", $token);
            $delete->execute();

            $message = "Password reset successful. <a href='Login.php'>Login</a>";
            $showForm = false;
        } else {
            $message = "Invalid or expired token.";
        }
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Reset Password</title>
</head>

<body>
    <h2>Reset Password</h2>
    <?php if ($message)
        echo "<p>$message</p>"; ?>

    <?php if ($showForm): ?>
        <form method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">



            <input type="password" name="password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit">Reset Password</button>
        </form>
    <?php endif; ?>
</body>

</html>