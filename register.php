<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        die("<h3>Passwords do not match!</h3><br><a href='signup.html'>Go back to Sign Up</a>");
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            die("<h3>Email is already registered!</h3><br><a href='signup.html'>Go back to Sign Up</a>");
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("sssss", $first_name, $last_name, $email, $hashed_password, $role);

            if ($insert_stmt->execute()) {
                echo "<h3>Registration successful!</h3><br><a href='login.html'>Proceed to Login</a>";
            } else {
                echo "<h3>Error during registration.</h3><br><a href='signup.html'>Try Again</a>";
            }
            $insert_stmt->close();
        }
        $stmt->close();
    }
} else {
    header("Location: signup.html");
}
?>