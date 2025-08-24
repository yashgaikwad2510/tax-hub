<?php
session_start();
require_once 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];

    // Server-side validation for password
    if ($password !== $confirm_password) {
        $_SESSION['registration_error'] = "Passwords do not match.";
        header("Location: register.php");
        exit();
    }

    if (!preg_match('/^(?=.*[!@#$%^&])[A-Za-z\d!@#$%^&*]{6,8}$/', $password)) {
        $_SESSION['registration_error'] = "Password must be 6 to 8 characters long and contain at least one special symbol.";
        header("Location: register.php");
        exit();
    }

    // Server-side validation for phone number
    if (!preg_match('/^\d{10}$/', $phone_number)) {
        $_SESSION['registration_error'] = "Phone number must be exactly 10 digits.";
        header("Location: register.php");
        exit();
    }

    // Check if the email, full_name, or phone number already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR full_name = ? OR phone_number = ?");
    $stmt->bind_param("sss", $email, $full_name, $phone_number);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result->num_rows > 0) {
        $_SESSION['registration_error'] = "User with the same email, full name, or phone number already exists.";
        header("Location: register.php");
        exit();
    } else {
        // **Hash the password before storing it**
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare statement for insertion
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, phone_number, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $full_name, $email, $hashed_password, $phone_number, $address);

        if ($stmt->execute()) {
            $_SESSION['registration_success'] = true;
            header("Location: login.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $conn->close();
}
?>
