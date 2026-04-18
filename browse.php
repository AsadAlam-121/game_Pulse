<?php
include 'includes/header.php';
require_once 'includes/db.php';

// Initialize base query
$query = "SELECT g.* FROM games g";
$count_query = "SELECT COUNT(g.id) FROM games g";
$params = [];
$conditions = [];

// Handle search
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchTerm = "%" . trim($_GET['search']) . "%";
    $conditions[] = "g.title LIKE ?";
    $params[] = $searchTerm;
}

// Handle genre filter
if (isset($_GET['genre']) && !empty($_GET['genre'])) {
    $query .= " JOIN game_genres gg ON g.id = gg.game_id";
    $count_query .= " JOIN game_genres gg ON g.id = gg.game_id";
    $conditions[] = "gg.genre_id = ?";
    $params[] = $_GET['genre'];
}

// Add conditions if any
if (count($conditions) > 0) {
    $where_clause = " WHERE " . implode(" AND ", $conditions);
    $query .= $where_clause;
    $count_query .= $where_clause;
}

// Pagination logic
$items_per_page = 6;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $items_per_page;

// Get total items for pagination
$count_stmt = $pdo->prepare($count_query);
$count_stmt->execute($params);
$total_items = $count_stmt->fetchColumn();
$total_pages = ceil($total_items / $items_per_page);

$query .= " ORDER BY g.title ASC LIMIT $items_per_page OFFSET $offset";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$games_raw = $stmt->fetchAll();

$games = [];
foreach ($games_raw as $game) {
    $p_stmt = $pdo->prepare("SELECT platform_name FROM game_platforms WHERE game_id = ?");
    $p_stmt->execute([$game['id']]);
    $game['platforms'] = $p_stmt->fetchAll(PDO::FETCH_COLUMN);
    $game['desc'] = $game['desc_text'];
    $games[] = $game;
}

// Fetch Genres for filter box
$g_stmt = $pdo->query("SELECT * FROM genres ORDER BY name ASC");
$all_genres = $g_stmt->fetchAll();
?>

<main>
    <div class="page-header" style="background: linear-gradient(135deg, rgba(0, 240, 255, 0.1) 0%, rgba(11, 12, 16, 1) 100%);">
        <div class="container" style="position:relative; z-index:2">
            <h1 class="page-title">Browse Games</h1>
            <p class="page-subtitle">Discover the largest database of video games, filter by genre, platform and release year. Find your next favorite game.</p>
        </div>
    </div>

    <section class="container">
        <!-- Advanced Filtering form -->
        <div class="section-header" style="flex-direction:column; align-items:flex-start; background:var(--card-bg); padding:20px; border-radius:15px; border:1px solid rgba(255,255,255,0.05); margin-bottom:40px;">
            <div style="font-size:1.1rem; font-weight:bold; margin-bottom:15px;">Advanced Filtering</div>
            <form action="browse.php" method="GET" class="filters" style="width:100%; flex-wrap:wrap; gap:20px;">
                <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($_GET['search']); ?>">
                <?php endif; ?>
                
                <select name="genre" class="filter-select" style="min-width:150px;">
                    <option value="">Any Genre</option>
                    <?php foreach($all_genres as $gnr): ?>
                        <option value="<?php echo $gnr['id']; ?>" <?php echo (isset($_GET['genre']) && $_GET['genre'] == $gnr['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($gnr['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <button type="submit" class="btn btn-glow-blue" style="margin-left:auto; padding:10px 30px;">Apply Filters</button>
            </form>
        </div>

        <div class="games-grid">
            <?php if (empty($games)): ?>
                <p style="text-align:center; width:100%; grid-column:1/-1;">No games found matching your filters.</p>
            <?php else: ?>
                <?php foreach ($games as $game): ?>
                    <div class="game-card card-border-<?php echo htmlspecialchars($game['border_color']); ?>">
                        <a href="detail.php?id=<?php echo htmlspecialchars($game['id']); ?>" style="text-decoration:none;">
                            <img src="<?php echo htmlspecialchars($game['image']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="game-card-img">
                        </a>
                        
                        <div class="game-card-content">
                            <div class="platforms">
                                <?php foreach($game['platforms'] as $plat): ?>
                                    <span class="platform-icon"><i class="<?php 
                                        $p = strtolower($plat);
                                        if($p=='pc') echo 'fab fa-windows';
                                        elseif($p=='ps5' || $p=='playstation') echo 'fab fa-playstation';
                                        elseif($p=='xbox') echo 'fab fa-xbox';
                                        elseif($p=='switch') echo 'fas fa-gamepad';
                                        else echo 'fas fa-gamepad';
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
                                            if($game['stars'] >= $i) echo '<i class="fas fa-star" style="color:var(--neon-orange)"></i>';
                                            elseif($game['stars'] == ($i-0.5)) echo '<i class="fas fa-star-half-alt" style="color:var(--neon-orange)"></i>';
                                            else echo '<i class="far fa-star" style="color:var(--neon-orange)"></i>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="game-desc">
                                <?php echo htmlspecialchars($game['desc']); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <?php if ($total_pages > 1): ?>
        <div style="display:flex; justify-content:center; gap:10px; margin-top:50px;">
            <?php 
            $query_args = $_GET; 
            
            if ($current_page > 1) {
                $query_args['page'] = $current_page - 1;
                $prev_url = "browse.php?" . http_build_query($query_args);
                echo '<a href="'.$prev_url.'" class="btn" style="background:var(--card-bg); border:1px solid rgba(255,255,255,0.1); color:var(--text-main); text-decoration:none;"><i class="fas fa-chevron-left"></i></a>';
            }
            
            for ($p = 1; $p <= $total_pages; $p++) {
                $query_args['page'] = $p;
                $page_url = "browse.php?" . http_build_query($query_args);
                if ($p == $current_page) {
                    echo '<span class="btn" style="background:var(--neon-blue); border:none; color:var(--bg-color)">'.$p.'</span>';
                } else {
                    echo '<a href="'.$page_url.'" class="btn" style="background:var(--card-bg); border:1px solid rgba(255,255,255,0.1); color:var(--text-main); text-decoration:none;">'.$p.'</a>';
                }
            }

            if ($current_page < $total_pages) {
                $query_args['page'] = $current_page + 1;
                $next_url = "browse.php?" . http_build_query($query_args);
                echo '<a href="'.$next_url.'" class="btn" style="background:var(--card-bg); border:1px solid rgba(255,255,255,0.1); color:var(--text-main); text-decoration:none;"><i class="fas fa-chevron-right"></i></a>';
            }
            ?>
        </div>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
