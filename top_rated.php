<?php
include 'includes/header.php';
require_once 'includes/db.php';

// Fetch games ordered by score for top rated
$stmt = $pdo->query("SELECT * FROM games ORDER BY score DESC LIMIT 10");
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
    <div class="page-header" style="background: linear-gradient(135deg, rgba(255, 170, 0, 0.1) 0%, rgba(11, 12, 16, 1) 100%);">
        <div class="container" style="position:relative; z-index:2">
            <h1 class="page-title" style="color:var(--neon-orange)">Top Rated Masterpieces</h1>
            <p class="page-subtitle">The absolute highest scoring titles according to the Game Pulse community and expert critics.</p>
        </div>
    </div>

    <section class="container" style="max-width:1000px;">
        
        <div style="margin-bottom:40px; text-align:right;">
            <select class="filter-select" style="min-width:200px; padding:10px;">
                <option>All Time</option>
                <option>This Year</option>
                <option>This Month</option>
                <option>This Week</option>
            </select>
        </div>

        <div>
            <?php 
            $rank = 1;
            foreach ($games as $game): 
            ?>
                <a href="detail.php?id=<?php echo htmlspecialchars($game['id']); ?>" style="text-decoration:none; color:inherit; display:block;">
                    <div class="ranked-item ranked-<?php echo $rank; ?>">
                        <div class="ranked-number"><?php echo $rank; ?></div>
                        
                        <img src="<?php echo htmlspecialchars($game['image']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" style="width:200px; object-fit:cover; border-right:1px solid rgba(255,255,255,0.05);">
                        
                        <div style="padding:25px; flex:1; display:flex; flex-direction:column; justify-content:center;">
                            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px;">
                                <h2 style="font-size:1.8rem; font-weight:900; color:var(--text-main); line-height:1.2; margin:0;">
                                    <?php echo htmlspecialchars($game['title']); ?>
                                </h2>
                                <div class="score-box score-<?php echo htmlspecialchars($game['score_color']); ?>" style="font-size:2.5rem; flex-shrink:0;">
                                    <?php echo htmlspecialchars($game['score']); ?>
                                </div>
                            </div>
                            
                            <div class="platforms" style="justify-content:flex-start; padding:0; margin:10px 0 15px 0;">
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
                            
                            <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.5;">
                                <?php echo htmlspecialchars($game['desc']); ?>
                            </p>
                        </div>
                    </div>
                </a>
            <?php 
                $rank++;
            endforeach; 
            ?>
        </div>
        
    </section>
</main>

<?php include 'includes/footer.php'; ?>
