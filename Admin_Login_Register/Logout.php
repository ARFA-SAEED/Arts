<?php
session_start();

// Destroy current session data
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

// ✅ Start a new session with a new ID
session_start();
session_regenerate_id(true); // This ensures a new session ID is used

// ✅ Set the logout success alert
$_SESSION['alert_login'] = [
    "type" => "success",
    "message" => "You have been logged out successfully.",
    "redirect" => false
];

// Redirect back to login page
header("Location: ../Admin_Login_Register/Login.php");
exit;
