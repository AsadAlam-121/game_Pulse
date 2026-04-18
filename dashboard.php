<?php
include 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);
$badge = strtoupper(substr($username, 0, 1));
?>

<main>
    <div class="page-header">
        <div class="container" style="position:relative; z-index:2">
            <h1 class="page-title">My Dashboard</h1>
            <p class="page-subtitle">Manage your profile, view your reviews, and customize your experience.</p>
        </div>
    </div>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="profile-header">
                <div class="profile-avatar-large">
                    <?php echo $badge; ?>
                </div>
                <h2><?php echo $username; ?></h2>
                <p style="color:var(--text-muted); font-size:0.9rem;">Member since 2026</p>
                <div style="margin-top:15px;">
                    <span class="news-tag" style="background:rgba(255,0,127,0.1); padding:5px 10px; border-radius:5px;">Pro Reviewer</span>
                </div>
            </div>
            
            <ul class="sidebar-menu">
                <li><a href="#" class="active"><i class="fas fa-home" style="width:25px;"></i> Overview</a></li>
                <li><a href="#"><i class="fas fa-star" style="width:25px;"></i> My Reviews</a></li>
                <li><a href="#"><i class="fas fa-heart" style="width:25px;"></i> Wishlist</a></li>
                <li><a href="#"><i class="fas fa-cog" style="width:25px;"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt" style="width:25px;"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            
            <div class="dashboard-card">
                <h3>Activity Summary</h3>
                <div class="stat-grid">
                    <div class="stat-box">
                        <div class="stat-value">14</div>
                        <div style="color:var(--text-muted); font-size:0.9rem;">Reviews Written</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value" style="color:var(--neon-pink)">32</div>
                        <div style="color:var(--text-muted); font-size:0.9rem;">Games Played</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value" style="color:var(--neon-orange)">245</div>
                        <div style="color:var(--text-muted); font-size:0.9rem;">Helpful Votes</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-card">
                <h3>Recent Reviews</h3>
                
                <div class="forum-topic" style="margin-bottom:10px;">
                    <div class="topic-icon" style="background:rgba(255,170,0,0.1); color:var(--neon-orange)">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <div class="topic-content">
                        <div class="topic-title">Elden Ring</div>
                        <div class="topic-meta">Reviewed on March 28, 2026</div>
                        <p style="font-size:0.9rem; color:var(--text-muted); margin-top:10px;">
                            "An absolute masterpiece of open world design. The sheer amount of secrets and engaging combat kept me hooked for over 150 hours."
                        </p>
                    </div>
                    <div class="topic-stats" style="flex-direction:column; align-items:flex-end;">
                        <div class="score-box score-orange" style="font-size:1.5rem;">9.5</div>
                        <div class="stars" style="font-size:0.8rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="forum-topic">
                    <div class="topic-icon" style="background:rgba(0,240,255,0.1); color:var(--neon-blue)">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <div class="topic-content">
                        <div class="topic-title">Cyberpunk 2077</div>
                        <div class="topic-meta">Reviewed on February 15, 2026</div>
                        <p style="font-size:0.9rem; color:var(--text-muted); margin-top:10px;">
                            "With the Phantom Liberty expansion, this game has truly redeemed itself. Night City has never looked better."
                        </p>
                    </div>
                    <div class="topic-stats" style="flex-direction:column; align-items:flex-end;">
                        <div class="score-box score-blue" style="font-size:1.5rem;">8.8</div>
                        <div class="stars" style="font-size:0.8rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                        </div>
                    </div>
                </div>

            </div>
            
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
