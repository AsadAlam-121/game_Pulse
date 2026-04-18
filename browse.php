<?php
include 'includes/header.php';
require_once 'includes/db.php';

// Fetch games for the browse page like on index.php
// For authentic prototype feel, we just pull everything available
$stmt = $pdo->query("SELECT * FROM games ORDER BY title ASC");
$games_raw = $stmt->fetchAll();

$games = [];
foreach ($games_raw as $game) {
    $p_stmt = $pdo->prepare("SELECT platform_name FROM game_platforms WHERE game_id = ?");
    $p_stmt->execute([$game['id']]);
    $game['platforms'] = $p_stmt->fetchAll(PDO::FETCH_COLUMN);
    $game['desc'] = $game['desc_text'];
    $games[] = $game;
}
?>

<main>
    <div class="page-header" style="background: linear-gradient(135deg, rgba(0, 240, 255, 0.1) 0%, rgba(11, 12, 16, 1) 100%);">
        <div class="container" style="position:relative; z-index:2">
            <h1 class="page-title">Browse Games</h1>
            <p class="page-subtitle">Discover the largest database of video games, filter by genre, platform and release year. Find your next favorite game.</p>
        </div>
    </div>

    <section class="container">
        <!-- Advanced Filter Mockup -->
        <div class="section-header" style="flex-direction:column; align-items:flex-start; background:var(--card-bg); padding:20px; border-radius:15px; border:1px solid rgba(255,255,255,0.05); margin-bottom:40px;">
            <div style="font-size:1.1rem; font-weight:bold; margin-bottom:15px;">Advanced Filtering</div>
            <div class="filters" style="width:100%; flex-wrap:wrap; gap:20px;">
                <select class="filter-select" style="min-width:150px;">
                    <option>Any Genre</option>
                    <option>Action</option>
                    <option>RPG</option>
                    <option>Shooter</option>
                    <option>Adventure</option>
                </select>
                <select class="filter-select" style="min-width:150px;">
                    <option>Any Platform</option>
                    <option>PC</option>
                    <option>PlayStation 5</option>
                    <option>Xbox Series X/S</option>
                    <option>Nintendo Switch</option>
                </select>
                <select class="filter-select" style="min-width:150px;">
                    <option>Release Year</option>
                    <option>2026</option>
                    <option>2025</option>
                    <option>2024</option>
                    <option>Older</option>
                </select>
                <select class="filter-select" style="min-width:150px;">
                    <option>Sort By</option>
                    <option>Title (A-Z)</option>
                    <option>Highest Rated</option>
                    <option>Most Reviewed</option>
                    <option>Newest Release</option>
                </select>
                
                <button class="btn btn-glow-blue" style="margin-left:auto; padding:10px 30px;">Apply Filters</button>
            </div>
        </div>

        <div class="games-grid">
            <?php foreach ($games as $game): ?>
                <div class="game-card card-border-<?php echo htmlspecialchars($game['border_color']); ?>">
                    <a href="detail.php?id=<?php echo htmlspecialchars($game['id']); ?>" style="text-decoration:none;">
                        <img src="<?php echo htmlspecialchars($game['image']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="game-card-img">
                    </a>
                    
                    <div class="game-card-content">
                        <div class="platforms">
                            <?php foreach($game['platforms'] as $plat): ?>
                                <span class="platform-icon"><i class="fab fa-<?php 
                                    $p = strtolower($plat);
                                    if($p=='pc') echo 'windows';
                                    elseif($p=='ps5' || $p=='playstation') echo 'playstation';
                                    elseif($p=='xbox') echo 'xbox';
                                    elseif($p=='switch') echo 'nintendo-switch';
                                    else echo 'gamepad';
                                ?>"></i></span>
                            <?php endforeach; ?>
                        </div>

                        <a href="detail.php?id=<?php echo htmlspecialchars($game['id']); ?>" style="text-decoration:none; color:inherit;">
                            <h3 class="game-title"><?php echo htmlspecialchars($game['title']); ?></h3>
                        </a>
                        
                        <div class="game-stats">
                            <div class="score-box score-<?php echo htmlspecialchars($game['score_color']); ?>">
                                <?php echo htmlspecialchars($game['score']); ?>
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
                                <div class="rating-count">10 Reviews</div>
                            </div>
                        </div>
                        <div class="game-desc">
                            <?php echo htmlspecialchars($game['desc']); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination Mockup -->
        <div style="display:flex; justify-content:center; gap:10px; margin-top:50px;">
            <button class="btn" style="background:var(--card-bg); border:1px solid rgba(255,255,255,0.1); color:var(--text-main)"><i class="fas fa-chevron-left"></i></button>
            <button class="btn" style="background:var(--neon-blue); border:none; color:var(--bg-color)">1</button>
            <button class="btn" style="background:var(--card-bg); border:1px solid rgba(255,255,255,0.1); color:var(--text-main)">2</button>
            <button class="btn" style="background:var(--card-bg); border:1px solid rgba(255,255,255,0.1); color:var(--text-main)">3</button>
            <button class="btn" style="background:var(--card-bg); border:1px solid rgba(255,255,255,0.1); color:var(--text-main)">...</button>
            <button class="btn" style="background:var(--card-bg); border:1px solid rgba(255,255,255,0.1); color:var(--text-main)"><i class="fas fa-chevron-right"></i></button>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
