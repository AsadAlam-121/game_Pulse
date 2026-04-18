<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Handle account update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_account'])) {
    $new_email = trim($_POST['email']);
    $new_password = $_POST['password'];
    
    if (!empty($new_password)) {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET email = ?, password_hash = ? WHERE id = ?");
        $stmt->execute([$new_email, $hash, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
        $stmt->execute([$new_email, $user_id]);
    }
    $success_msg = "Account updated successfully!";
}

// Handle remove favorite
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_favorite'])) {
    $game_id = $_POST['game_id'];
    $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND game_id = ?")->execute([$user_id, $game_id]);
    $success_msg = "Game removed from favorites.";
}

// Handle delete review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_review'])) {
    $review_id = $_POST['review_id'];
    $pdo->prepare("DELETE FROM reviews WHERE id = ? AND user_id = ?")->execute([$review_id, $user_id]);
    $success_msg = "Review deleted.";
}

// Handle edit review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_review'])) {
    $review_id = $_POST['review_id'];
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);
    if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
        $pdo->prepare("UPDATE reviews SET rating = ?, comment = ? WHERE id = ? AND user_id = ?")->execute([$rating, $comment, $review_id, $user_id]);
        $success_msg = "Review updated.";
    }
}

$username = htmlspecialchars($_SESSION['username']);
$badge = strtoupper(substr($username, 0, 1));

// Fetch user data
$u_stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$u_stmt->execute([$user_id]);
$user_data = $u_stmt->fetch();

// Fetch reviews
$r_stmt = $pdo->prepare("SELECT r.*, g.title, g.score_color FROM reviews r JOIN games g ON r.game_id = g.id WHERE r.user_id = ? ORDER BY r.created_at DESC");
$r_stmt->execute([$user_id]);
$my_reviews = $r_stmt->fetchAll();

// Fetch favorites
$f_stmt = $pdo->prepare("SELECT g.* FROM favorites f JOIN games g ON f.game_id = g.id WHERE f.user_id = ?");
$f_stmt->execute([$user_id]);
$my_favorites = $f_stmt->fetchAll();

include 'includes/header.php';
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
                <li><a href="#" onclick="showTab('overview'); return false;" class="tab-link active"><i class="fas fa-home" style="width:25px;"></i> Overview</a></li>
                <li><a href="#" onclick="showTab('reviews'); return false;" class="tab-link"><i class="fas fa-star" style="width:25px;"></i> My Reviews</a></li>
                <li><a href="#" onclick="showTab('favorites'); return false;" class="tab-link"><i class="fas fa-heart" style="width:25px;"></i> Wishlist</a></li>
                <li><a href="#" onclick="showTab('settings'); return false;" class="tab-link"><i class="fas fa-cog" style="width:25px;"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt" style="width:25px;"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            
            <?php if(isset($success_msg)): ?>
                <div class="success-msg"><?php echo $success_msg; ?></div>
            <?php endif; ?>
            
            <div class="dashboard-card tab-content" id="overview">
                <h3>Activity Summary</h3>
                <div class="stat-grid">
                    <div class="stat-box">
                        <div class="stat-value"><?php echo count($my_reviews); ?></div>
                        <div style="color:var(--text-muted); font-size:0.9rem;">Reviews Written</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value" style="color:var(--neon-pink)"><?php echo count($my_favorites); ?></div>
                        <div style="color:var(--text-muted); font-size:0.9rem;">Favorited Games</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value" style="color:var(--neon-orange)">Pro</div>
                        <div style="color:var(--text-muted); font-size:0.9rem;">Account Status</div>
                    </div>
                </div>
            </div>

            <!-- Settings -->
            <div class="dashboard-card tab-content" id="settings" style="display:none;">
                <h3>Account Settings</h3>
                <form method="POST">
                    <div class="form-group" style="margin-bottom:15px;">
                        <label>Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($user_data['username'] ?? ''); ?>" disabled style="width:100%; padding:10px; background:rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.2); color:#aaa; border-radius:5px;">
                        <small style="color:var(--text-muted);">Username cannot be changed.</small>
                    </div>
                    <div class="form-group" style="margin-bottom:15px;">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>" required style="width:100%; padding:10px; background:rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.2); color:white; border-radius:5px;">
                    </div>
                    <div class="form-group" style="margin-bottom:15px;">
                        <label>New Password (leave blank to keep current)</label>
                        <input type="password" name="password" placeholder="New Password" style="width:100%; padding:10px; background:rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.2); color:white; border-radius:5px;">
                    </div>
                    <button type="submit" name="update_account" class="btn btn-glow-blue" style="margin-top:10px;">Update Account</button>
                </form>
            </div>

            <div class="dashboard-card tab-content" id="favorites" style="display:none;">
                <h3>My Favorites List</h3>
                <?php if (empty($my_favorites)): ?>
                    <p style="color:var(--text-muted);">You haven't added any games to your favorites yet.</p>
                <?php else: ?>
                    <ul style="list-style:none; padding:0;">
                        <?php foreach($my_favorites as $fav): ?>
                            <li style="padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); display:flex; align-items:center; gap:15px;">
                                <img src="<?php echo htmlspecialchars($fav['image']); ?>" style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
                                <a href="detail.php?id=<?php echo $fav['id']; ?>" style="color:var(--neon-<?php echo htmlspecialchars($fav['border_color']); ?>); text-decoration:none; font-weight:bold; flex:1;"><?php echo htmlspecialchars($fav['title']); ?></a>
                                <form method="POST">
                                    <input type="hidden" name="game_id" value="<?php echo $fav['id']; ?>">
                                    <button type="submit" name="remove_favorite" class="btn btn-glow-blue" style="padding:5px 10px; font-size:0.8rem; border-color:#ff4d4d; color:#ff4d4d;"><i class="fas fa-trash"></i> Remove</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="dashboard-card tab-content" id="reviews" style="display:none;">
                <h3>Recent Reviews</h3>
                <?php if(empty($my_reviews)): ?>
                    <p style="color:var(--text-muted);">You haven't written any reviews yet.</p>
                <?php else: ?>
                    <?php foreach($my_reviews as $rev): ?>
                        <div class="forum-topic" style="margin-bottom:10px; flex-direction:column; align-items:stretch;">
                            <div style="display:flex;">
                                <div class="topic-icon" style="background:rgba(255,170,0,0.1); color:var(--neon-orange)">
                                    <i class="fas fa-comment-dots"></i>
                                </div>
                                <div class="topic-content">
                                    <a href="detail.php?id=<?php echo $rev['game_id']; ?>" style="text-decoration:none;">
                                        <div class="topic-title" style="color:var(--neon-<?php echo htmlspecialchars($rev['score_color']); ?>);"><?php echo htmlspecialchars($rev['title']); ?></div>
                                    </a>
                                    <div class="topic-meta">Reviewed on <?php echo date('F j, Y', strtotime($rev['created_at'])); ?></div>
                                    <p style="font-size:0.9rem; color:var(--text-muted); margin-top:10px;">
                                        "<?php echo nl2br(htmlspecialchars($rev['comment'])); ?>"
                                    </p>
                                </div>
                                <div class="topic-stats" style="flex-direction:column; align-items:flex-end;">
                                    <div class="score-box score-<?php echo htmlspecialchars($rev['score_color']); ?>" style="font-size:1.5rem;"><?php echo $rev['rating']; ?>.0</div>
                                    <div class="stars" style="font-size:0.8rem;">
                                        <?php 
                                        for($i=1; $i<=5; $i++){
                                            if($rev['rating'] >= $i) echo '<i class="fas fa-star" style="color:var(--neon-orange)"></i>';
                                            else echo '<i class="far fa-star" style="color:var(--neon-orange)"></i>';
                                        }
                                        ?>
                                    </div>
                                    <div style="margin-top:15px; display:flex; gap:10px;">
                                        <button class="btn" style="padding:5px 10px; font-size:0.8rem; background:var(--card-bg); border:1px solid rgba(255,255,255,0.2); color:white; cursor:pointer;" onclick="document.getElementById('edit_form_<?php echo $rev['id']; ?>').style.display='block';">Edit</button>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="review_id" value="<?php echo $rev['id']; ?>">
                                            <button type="submit" name="delete_review" class="btn" style="padding:5px 10px; font-size:0.8rem; background:rgba(255,0,0,0.1); border:1px solid rgba(255,0,0,0.3); color:#ff4d4d; cursor:pointer;">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Inline Edit Form -->
                            <div id="edit_form_<?php echo $rev['id']; ?>" style="display:none; margin-top:20px; padding-top:20px; border-top:1px solid rgba(255,255,255,0.1);">
                                <form method="POST">
                                    <input type="hidden" name="review_id" value="<?php echo $rev['id']; ?>">
                                    <div class="form-group">
                                        <label>Update Rating (1-5)</label>
                                        <select name="rating" class="filter-select" style="width:100%; border:1px solid rgba(255,255,255,0.25); background:rgba(0,0,0,0.5); padding:10px;" required>
                                            <option value="5" <?php echo $rev['rating']==5 ? 'selected' : ''; ?>>5 - Masterpiece</option>
                                            <option value="4" <?php echo $rev['rating']==4 ? 'selected' : ''; ?>>4 - Great</option>
                                            <option value="3" <?php echo $rev['rating']==3 ? 'selected' : ''; ?>>3 - Good</option>
                                            <option value="2" <?php echo $rev['rating']==2 ? 'selected' : ''; ?>>2 - Bad</option>
                                            <option value="1" <?php echo $rev['rating']==1 ? 'selected' : ''; ?>>1 - Terrible</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Update Comment</label>
                                        <textarea name="comment" rows="3" style="width:100%; padding: 10px; background:rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.25); border-radius:8px; color:white;" required><?php echo htmlspecialchars($rev['comment']); ?></textarea>
                                    </div>
                                    <div style="display:flex; gap:10px;">
                                        <button type="submit" name="edit_review" class="btn btn-glow-blue" style="padding:8px 15px;">Save Changes</button>
                                        <button type="button" class="btn" style="padding:8px 15px; background:var(--card-bg); border:1px solid rgba(255,255,255,0.2); color:white;" onclick="document.getElementById('edit_form_<?php echo $rev['id']; ?>').style.display='none';">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</main>

<script>
function showTab(tabId) {
    document.querySelectorAll('.tab-link').forEach(el => el.classList.remove('active'));
    event.currentTarget.classList.add('active');
    
    document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
    document.getElementById(tabId).style.display = 'block';
}

// Support auto-opening a tab from submission redirect fallback
<?php if(isset($_POST['edit_review']) || isset($_POST['delete_review'])): ?>
    showTab('reviews');
<?php elseif(isset($_POST['remove_favorite'])): ?>
    showTab('favorites');
<?php elseif(isset($_POST['update_account'])): ?>
    showTab('settings');
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
