<?php
session_start(); // সেশন শুরু (লগইন তথ্য মনে রাখার জন্য)
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // ইমেইল চেক করা
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // পাসওয়ার্ড ভেরিফাই করা
        if (password_verify($password, $row['password'])) {
            // সেশনে তথ্য রাখা
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['full_name'];
            $_SESSION['role'] = $row['role']; // user or admin
            
            // সফল হলে হোমপেজে পাঠানো (আপাতত index.php তে পাঠাবে, যা আমরা পরে বানাব)
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Incorrect Password!');</script>";
        }
    } else {
        echo "<script>alert('User not found! Please Sign Up.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniFinder - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-body">
    <div class="container">
        <div class="logo-area">
            <div class="logo-circle">
                <i class="fa-solid fa-cube"></i>
            </div>
        </div>
        <h2>Uni<span>Finder</span> Login</h2>
        <form action="" method="POST">
            <div class="input-group">
                <i class="fa-regular fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="input-group">
                <i class="fa-solid fa-key"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn-primary">Login</button>
        </form>
        <div class="footer-text">
            Dont have an account? <a href="signup.php">Sign Up</a>
        </div>
    </div>
</body>
</html>