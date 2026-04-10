<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, first_name, last_name, password FROM users WHERE email = ? AND role = ?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            // Password is correct, start a session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_role'] = $role;
            $_SESSION['user_name'] = $row['first_name'] . ' ' . $row['last_name'];

            header("Location: dashboard.php");
            exit();
        } else {
            die("<h3>Incorrect password!</h3><br><a href='login.html'>Go back to Login</a>");
        }
    } else {
        die("<h3>No user found with the provided email and role.</h3><br><a href='login.html'>Go back to Login</a>");
    }
    $stmt->close();
} else {
    header("Location: login.html");
}
?>