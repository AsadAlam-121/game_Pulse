<?php
include 'includes/header.php';
require_once 'includes/db.php';

// Fetch random games for the home page 
$stmt = $pdo->query("SELECT * FROM games ORDER BY RAND() LIMIT 6");
$games_raw = $stmt->fetchAll();

$games = [];
foreach ($games_raw as $game) {
    // Fetch platforms for each game
    $p_stmt = $pdo->prepare("SELECT platform_name FROM game_platforms WHERE game_id = ?");
    $p_stmt->execute([$game['id']]);
    $game['platforms'] = $p_stmt->fetchAll(PDO::FETCH_COLUMN);
    $game['desc'] = $game['desc_text']; 
    $games[] = $game;
}
$hero_image = '../.gemini/antigravity/brain/8cef47fd-192b-4154-af52-e888e8f5ebd1/game_pulse_hero_1772634989664.png';
if(!file_exists($hero_image)){
    $hero_image_url = 'assets/rdr2_banner.jpg'; 
} else {
    $hero_image_url = 'assets/rdr2_banner.jpg'; 
}
?>

<main>
    <!-- Hero Banner section -->
    <div class="hero">
        <img src="<?php echo $hero_image_url; ?>" alt="Eldoria Hero Image" class="hero-bg">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Red Dead<br>Redemption 2</h1>
            <p>Experience the sprawling, epic tale of life in America's unforgiving heartland.</p>
            
            <div class="hero-rating">
                <div class="score"><i class="fas fa-star" style="color:var(--neon-orange)"></i> 10.0</div>
                <div class="badge">Must-Play</div>
            </div>

            <div class="hero-buttons">
                <a href="#" class="btn btn-glow-orange">READ REVIEW</a>
                <a href="#" class="btn btn-glow-blue">WATCH TRAILER</a>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <section class="container">
        <div class="section-header">
            <h2>February Hot Reviews</h2>
            <div class="filters">
                <select class="filter-select">
                    <option>Genre</option>
                    <option>RPG</option>
                    <option>Action</option>
                    <option>Shooter</option>
                </select>
                <select class="filter-select">
                    <option>Platform</option>
                    <option>PC</option>
                    <option>PS5</option>
                    <option>Xbox Series X</option>
                </select>
            </div>
        </div>

        <div class="games-grid">
            <?php foreach ($games as $game): ?>
                <div class="game-card card-border-<?php echo $game['border_color']; ?>">
                    <a href="detail.php?id=<?php echo $game['id']; ?>" style="text-decoration:none;">
                        <img src="<?php echo $game['image']; ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="game-card-img">
                    </a>
                    
                    <div class="game-card-content">
                        <div class="platforms">
                            <?php foreach ($game['platforms'] as $plat): ?>
                                <span class="platform-icon"><i class="<?php
                                $p = strtolower($plat);
                                if ($p == 'pc') echo 'fab fa-windows';
                                elseif ($p == 'ps5' || $p == 'playstation') echo 'fab fa-playstation';
                                elseif ($p == 'xbox') echo 'fab fa-xbox';
                                elseif ($p == 'switch') echo 'fas fa-gamepad';
                                else echo 'fas fa-gamepad';
                                ?>"></i></span>
                            <?php endforeach; ?>
                        </div>

                        <a href="detail.php?id=<?php echo $game['id']; ?>" style="text-decoration:none; color:inherit;">
                            <h3 class="game-title"><?php echo htmlspecialchars($game['title']); ?></h3>
                        </a>
                        
                        <div class="game-stats">
                            <div class="score-box score-<?php echo $game['score_color']; ?>">
                                <?php echo $game['score']; ?>
                            </div>
                            <div>
                                <div class="stars">
                                    <?php 
                                    for($i=1; $i<=5; $i++){
                                        if($game['stars'] >= $i) echo '<i class="fas fa-star"></i>';
                                        elseif($game['stars'] == ($i-0.5)) echo '<i class="fas fa-star-half-alt"></i>';
                                        else echo '<i class="far fa-star"></i>';
                                    }
                                    ?>
                                </div>
                                <div class="rating-count">10</div>
                            </div>
                        </div>
                        <div class="game-desc">
                            <?php echo $game['desc']; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
