<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Pulse - Gaming Reviews</title>
    <!-- Google Fonts for Modern Appearance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <a href="index.php" class="logo">
        <div class="logo-icon">P</div>
        GAME<br>PULSE
    </a>
    
    <div class="search-bar">
        <input type="text" placeholder="Search games, genres, platforms...">
        <i class="fas fa-search"></i>
    </div>

    <ul class="nav-links">
        <li><a href="browse.php">Browse</a></li>
        <li><a href="top_rated.php">Top Rated</a></li>
        <li><a href="news.php">News</a></li>
        <li><a href="community.php">Community</a></li>
        <li><a href="about.php">About</a></li>
    </ul>

    <div class="auth-buttons">
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="user-profile">
                <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
                <div style="line-height:1.2;">
                    <div style="font-size:0.8rem; color:var(--text-muted)">My Account</div>
                    <div style="font-weight:bold; font-size:0.9rem;"><?php echo htmlspecialchars($_SESSION['username']); ?> <i class="fas fa-chevron-down"></i></div>
                </div>
            </a>
            <a href="logout.php" style="color:var(--text-muted); margin-left:10px;"><i class="fas fa-sign-out-alt"></i></a>
        <?php else: ?>
            <a href="login.php" class="btn btn-signin">SIGN IN</a>
        <?php endif; ?>
    </div>
</header>
