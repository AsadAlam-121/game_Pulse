<?php
require_once 'includes/db.php';

// Fetch the game details
$game_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$game_id]);
$game = $stmt->fetch();

if (!$game) {
    die("Game not found.");
}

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
                    <span class="platform-icon" style="font-size: 1.5rem; margin-right: 15px;"><i class="fab fa-<?php 
                        $p = strtolower($plat);
                        if($p=='pc') echo 'windows';
                        elseif($p=='ps5' || $p=='playstation') echo 'playstation';
                        elseif($p=='xbox') echo 'xbox';
                        elseif($p=='switch') echo 'nintendo-switch';
                        else echo 'gamepad';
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
            </div>

            <div class="game-desc" style="font-size: 1.2rem; line-height: 1.6; color: rgba(255,255,255,0.8); margin-bottom: 40px;">
                <h3>About This Game</h3>
                <p><?php echo nl2br(htmlspecialchars($game['desc_text'])); ?></p>
            </div>
            
            <a href="index.php" class="btn btn-glow-blue">&larr; Back to Collection</a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
