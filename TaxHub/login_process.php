<?php
session_start();
require_once 'db_config.php';

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    // Validate inputs
    if (empty($login) || empty($password)) {
        $_SESSION['error'] = "Please fill in all fields";
        header("Location: login.php");
        exit();
    }

    // Prepare statement
    $stmt = $conn->prepare("SELECT id, full_name, email, password FROM users WHERE email = ? OR phone_number = ?");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        
        if (password_verify($password, $row['password'])) {
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['full_name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['LAST_ACTIVITY'] = time(); // Set last activity time

            header("Location: option.php");
            exit();
        }
    }
    
    // Generic error message for security
    $_SESSION['error'] = "Invalid credentials";
    header("Location: login.php");
    exit();
}

header("Location: login.php");
exit();
?>