<?php
session_start();
require_once "Connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepare statement
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['User_password'])) {
            // ✅ Success: set session
            $_SESSION['user_id']   = $user['User_id'];       // DB column
            $_SESSION['user_role'] = $user['user_role'];     // DB column
            $_SESSION['username']  = $user['username'];

            // Optional: Success alert via session
            $_SESSION['alert_login'] = [
                "type" => "success",
                "message" => "Welcome Back, " . $user['username'] . "!"
            ];

            // Redirect to Dashboard
            header("Location: ../Admin/Dashboard.php");
            exit;

        } else {
            // ❌ Wrong password
            $_SESSION['alert_login'] = [
                "type" => "error",
                "message" => "Invalid password, try again."
            ];
            header("Location: Login.php");
            exit;
        }

    } else {
        // ❌ No user found
        $_SESSION['alert_login'] = [
            "type" => "error",
            "message" => "No account found with this email."
        ];
        header("Location: Login.php");
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>
