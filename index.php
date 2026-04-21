<?php
session_start();

// ইউজার লগইন না থাকলে লগইন পেজে পাঠাবে
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniFinder - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* সার্চ ফর্মের স্টাইল ফিক্স */
        form.hero-search-box {
            display: flex;
            align-items: center;
        }
        .search-submit-btn {
            display: none; 
        }
        
        /* বাউন্স এনিমেশন */
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-10px);}
            60% {transform: translateY(-5px);}
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <header class="hero-section">
        <h1 class="hero-title">Report, Search, and Recover <br> Lost & Found Items.</h1>
        
        <form action="browse.php" method="GET" class="hero-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" placeholder="Search for lost or found items..." autocomplete="off">
            <button type="submit" class="search-submit-btn"></button>
        </form>

        <div class="action-buttons">
            <a href="report_lost.php" class="btn-lost">
                <i class="fa-solid fa-box-open"></i> Report Lost Item
            </a>
            <a href="report_found.php" class="btn-found">
                <i class="fa-solid fa-circle-check"></i> Report Found Item
            </a>
        </div>
        
        <div style="margin-top: 50px; opacity: 0.8; animation: bounce 2s infinite; cursor: pointer;" onclick="window.location.href='browse.php'">
            <p style="font-size: 14px; margin-bottom: 5px;">Scroll Down to Browse</p>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
    </header>

    <div style="height: 600px; background: transparent;"></div>

    <script>
        // ১. স্ক্রল ইভেন্ট (যদি স্ক্রলবার থাকে)
        window.addEventListener('scroll', function() {
            if (window.scrollY > 10) { // ১০ পিক্সেল স্ক্রল করলেই কাজ করবে
                window.location.href = 'browse.php';
            }
        });

        // ২. মাউস হুইল ইভেন্ট (যদি স্ক্রলবার না থাকে তবুও চাকা ঘোরালে কাজ করবে)
        window.addEventListener('wheel', function(event) {
            if (event.deltaY > 0) { // নিচের দিকে চাকা ঘোরালে
                window.location.href = 'browse.php';
            }
        });
    </script>

</body>
</html>