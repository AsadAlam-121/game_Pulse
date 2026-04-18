<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/db.php';

$game_id = $_GET['id'] ?? 0;

// Handle Review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (isset($_SESSION['user_id'])) {
        $rating = (int)$_POST['rating'];
        $comment = trim($_POST['comment']);
        if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
            $stmt = $pdo->prepare("INSERT INTO reviews (user_id, game_id, rating, comment) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $game_id, $rating, $comment]);
            $success_msg = "Review submitted successfully!";
        } else {
            $error_msg = "Please provide a valid rating and comment.";
        }
    } else {
        $error_msg = "You must be logged in to submit a review.";
    }
}

// Handle Favorite Toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_favorite'])) {
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM favorites WHERE user_id = ? AND game_id = ?");
        $stmt->execute([$_SESSION['user_id'], $game_id]);
        if ($stmt->fetch()) {
            $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND game_id = ?")->execute([$_SESSION['user_id'], $game_id]);
        } else {
            $pdo->prepare("INSERT INTO favorites (user_id, game_id) VALUES (?, ?)")->execute([$_SESSION['user_id'], $game_id]);
        }
    }
}

// Fetch game
$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$game_id]);
$game = $stmt->fetch();
if (!$game) die("Game not found.");

// Check if favorited
$is_favorited = false;
if (isset($_SESSION['user_id'])) {
    $fav_stmt = $pdo->prepare("SELECT * FROM favorites WHERE user_id = ? AND game_id = ?");
    $fav_stmt->execute([$_SESSION['user_id'], $game_id]);
    $is_favorited = (bool)$fav_stmt->fetch();
}

// Fetch reviews
$rev_stmt = $pdo->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.game_id = ? ORDER BY r.created_at DESC");
$rev_stmt->execute([$game_id]);
$reviews = $rev_stmt->fetchAll();

// Fetch platforms
$p_stmt = $pdo->prepare("SELECT platform_name FROM game_platforms WHERE game_id = ?");
$p_stmt->execute([$game_id]);
$platforms = $p_stmt->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<main class="container" style="padding-top: 100px; min-height: 80vh;">
    <div class="detail-container" style="display: flex; gap: 40px; margin-top: 20px; flex-wrap: wrap;">
        
        <div class="detail-image" style="flex: 1; min-width: 300px;">
            <img src="<?php echo htmlspecialchars($game['image']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" style="width: 100%; border-radius: 12px; box-shadow: 0 0 20px var(--neon-<?php echo $game['border_color']; ?>); border: 2px solid var(--neon-<?php echo $game['border_color']; ?>);">
        </div>

        <div class="detail-content" style="flex: 1.5; min-width: 300px;">
            <h1 style="color: var(--neon-<?php echo $game['border_color']; ?>); font-size: 3rem; margin-bottom: 10px;"><?php echo htmlspecialchars($game['title']); ?></h1>
            
            <div class="platforms" style="margin-bottom: 20px;">
                <?php foreach($platforms as $plat): ?>
                    <span class="platform-icon" style="font-size: 1.5rem; margin-right: 15px;"><i class="<?php 
                        $p = strtolower($plat);
                        if($p=='pc') echo 'fab fa-windows';
                        elseif($p=='ps5' || $p=='playstation') echo 'fab fa-playstation';
                        elseif($p=='xbox') echo 'fab fa-xbox';
                        elseif($p=='switch') echo 'fas fa-gamepad';
                        else echo 'fas fa-gamepad';
                    ?>"></i></span>
                <?php endforeach; ?>
            </div>

            <div class="game-stats" style="margin-bottom: 30px; display: flex; align-items: center; gap: 20px;">
                <div class="score-box score-<?php echo $game['score_color']; ?>" style="font-size: 2rem; padding: 10px 20px;">
                    <?php echo $game['score']; ?>
                </div>
                <div class="stars" style="color: var(--neon-orange); font-size: 1.5rem;">
                    <?php 
                    for($i=1; $i<=5; $i++){
                        if($game['stars'] >= $i) echo '<i class="fas fa-star"></i>';
                        elseif($game['stars'] == ($i-0.5)) echo '<i class="fas fa-star-half-alt"></i>';
                        else echo '<i class="far fa-star"></i>';
                    }
                    ?>
                </div>
                 <form method="POST" style="margin-left:auto;">
                    <button type="submit" name="toggle_favorite" class="btn" style="background:none; border:2px solid var(--neon-pink); color:<?php echo $is_favorited ? 'var(--neon-pink)' : 'white'; ?>;">
                        <i class="<?php echo $is_favorited ? 'fas' : 'far'; ?> fa-heart"></i> <?php echo $is_favorited ? 'Favorited' : 'Add to Favorites'; ?>
                    </button>
                </form>
            </div>

            <div style="display:flex; gap: 20px; margin-bottom:20px; font-size:0.9rem; color:var(--text-muted);">
                <div><strong>Director:</strong> <?php echo htmlspecialchars($game['director']); ?></div>
                <div><strong>Publisher:</strong> <?php echo htmlspecialchars($game['publisher']); ?></div>
                <div><strong>Release Date:</strong> <?php echo htmlspecialchars($game['release_date']); ?></div>
            </div>

            <div class="game-desc" style="font-size: 1.2rem; line-height: 1.6; color: rgba(255,255,255,0.8); margin-bottom: 40px;">
                <h3>About This Game</h3>
                <p><?php echo nl2br(htmlspecialchars($game['desc_text'])); ?></p>
            </div>
            
            <a href="index.php" class="btn btn-glow-blue">&larr; Back to Collection</a>
        </div>
    </div>

    <div style="margin-top: 50px; padding-top: 50px; border-top: 1px solid rgba(255,255,255,0.1);">
        <h2 style="margin-bottom: 30px;">User Reviews</h2>

        <?php if(isset($success_msg)): ?>
            <div class="success-msg"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if(isset($error_msg)): ?>
            <div class="error-msg"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <?php if(isset($_SESSION['user_id'])): ?>
            <div style="background:var(--card-bg); padding:30px; border-radius:15px; border:1px solid rgba(255,255,255,0.05); margin-bottom: 40px;">
                <h3>Write a Review</h3>
                <form method="POST" style="margin-top:20px;">
                    <div class="form-group">
                        <label>Rating (1-5)</label>
                        <select name="rating" class="filter-select" style="width:100%; border:1px solid rgba(255,255,255,0.25); background:rgba(0,0,0,0.5); padding:12px;" required>
                            <option value="5">5 - Masterpiece</option>
                            <option value="4">4 - Great</option>
                            <option value="3">3 - Good</option>
                            <option value="2">2 - Bad</option>
                            <option value="1">1 - Terrible</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Your Review</label>
                        <textarea name="comment" rows="4" style="width:100%; padding: 12px; background:rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.25); border-radius:8px; color:white;" required></textarea>
                    </div>
                    <button type="submit" name="submit_review" class="btn btn-glow-orange">Submit Review</button>
                </form>
            </div>
        <?php else: ?>
            <p><a href="login.php" style="color:var(--neon-blue);">Log in</a> to write a review.</p>
        <?php endif; ?>

        <div style="display: flex; flex-direction: column; gap: 20px;">
            <?php if(empty($reviews)): ?>
                <p style="color:var(--text-muted);">No reviews yet. Be the first to review!</p>
            <?php else: ?>
                <?php foreach($reviews as $rev): ?>
                    <div style="background:var(--card-bg); padding:20px; border-radius:10px; border:1px solid rgba(255,255,255,0.05);">
                        <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                            <strong style="color:var(--neon-blue);"><?php echo htmlspecialchars($rev['username']); ?></strong>
                            <div class="stars" style="color:var(--neon-orange);">
                                <?php 
                                for($i=1; $i<=5; $i++){
                                    if($rev['rating'] >= $i) echo '<i class="fas fa-star"></i>';
                                    else echo '<i class="far fa-star"></i>';
                                }
                                ?>
                            </div>
                        </div>
                        <p style="color:rgba(255,255,255,0.8); font-size:0.95rem;"><?php echo nl2br(htmlspecialchars($rev['comment'])); ?></p>
                        <div style="font-size:0.8rem; color:var(--text-muted); margin-top:10px;"><?php echo date('M j, Y', strtotime($rev['created_at'])); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
