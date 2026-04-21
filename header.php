<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar">
    <a href="index.php" class="nav-logo">
        <i class="fa-solid fa-magnifying-glass-location"></i> 
        Uni<span>Finder</span>
    </a>
    
    <div class="menu-toggle" id="mobile-menu">
        <i class="fa-solid fa-bars"></i>
    </div>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="browse.php">Browse</a></li>
      <li><a href="chat.php"><i class="fa-regular fa-comments"></i> Messages</a></li>

        
        <li class="mobile-user-link">
            <?php if (isset($_SESSION['user_id'])): 
                $dashboard_link = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') ? "admin_dashboard.php" : "user_dashboard.php";
            ?>
                <a href="<?php echo $dashboard_link; ?>" class="user-btn-mobile">
                    <i class="fa-solid fa-user-circle"></i> 
                    <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                </a>
            <?php else: ?>
                <a href="login.php" class="user-btn-mobile">Login</a>
            <?php endif; ?>
        </li>
    </ul>

    <div class="user-menu desktop-user-menu">
        <?php if (isset($_SESSION['user_id'])): 
            $dashboard_link = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') ? "admin_dashboard.php" : "user_dashboard.php";
        ?>
            <a href="<?php echo $dashboard_link; ?>" class="user-btn">
                <i class="fa-solid fa-user-circle"></i> 
                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </a>
        <?php else: ?>
            <a href="login.php" class="user-btn">Login</a>
        <?php endif; ?>
    </div>
</nav>

<script>
    const menuToggle = document.getElementById('mobile-menu');
    const navLinks = document.querySelector('.nav-links');

    menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
</script>