<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>

<body>

    <header>
        <a href="index.php" class="logo">
            <div class="logo-icon">P</div>
            GAME<br>PULSE
        </a>

        <div class="search-bar">
            <form action="browse.php" method="GET" style="display: flex; width: 100%;">
                <input type="text" name="search" placeholder="Search games, genres..."
                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                    style="flex; 1; background:none; border:none; color:inherit; outline:none; padding: 5px;">
                <button type="submit"
                    style="background:none; border:none; color:inherit; cursor:pointer; padding:5px;"><i
                        class="fas fa-search"></i></button>
            </form>
        </div>

        <ul class="nav-links">
            <li class="dropdown">
                <a href="browse.php" class="dropbtn">Browse <i class="fas fa-caret-down"></i></a>
                <div class="dropdown-content">
                    <a href="browse.php?genre=1">RPG</a>
                    <a href="browse.php?genre=2">Action</a>
                    <a href="browse.php?genre=3">Shooter</a>
                    <a href="browse.php?genre=4">Adventure</a>
                    <a href="browse.php?genre=5">Open World</a>
                    <a href="browse.php?genre=6">Strategy</a>
                </div>
            </li>
            <li><a href="top_rated.php">Top Rated</a></li>
            <li><a href="news.php">News</a></li>
            <li><a href="community.php">Community</a></li>
            <li><a href="about.php">About</a></li>
        </ul>

        <div class="auth-buttons">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="user-profile">
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
                    <div style="line-height:1.2;">
                        <div style="font-size:0.8rem; color:var(--text-muted)">My Account</div>
                        <div style="font-weight:bold; font-size:0.9rem;">
                            <?php echo htmlspecialchars($_SESSION['username']); ?> <i class="fas fa-chevron-down"></i></div>
                    </div>
                </a>
                <a href="logout.php" style="color:var(--text-muted); margin-left:10px;"><i
                        class="fas fa-sign-out-alt"></i></a>
            <?php else: ?>
                <a href="login.php" class="btn btn-signin">SIGN IN</a>
            <?php endif; ?>
        </div>
    </header>