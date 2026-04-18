<?php include 'includes/header.php'; ?>

<main>
    <div class="page-header" style="background: linear-gradient(135deg, rgba(0, 240, 255, 0.1) 0%, rgba(11, 12, 16, 1) 100%);">
        <div class="container" style="position:relative; z-index:2">
            <h1 class="page-title" style="color:var(--neon-blue)">Community Forums</h1>
            <p class="page-subtitle">Join thousands of gamers discussing strategies, finding groups, and debating the best games of all time.</p>
        </div>
    </div>

    <section class="container" style="display:flex; gap:40px; max-width:1400px; padding: 40px;">
        
        <!-- Main Forums -->
        <div style="flex:3;">
            <div class="section-header" style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:15px; margin-bottom:20px;">
                <h2 style="font-size:1.5rem; margin:0;">General Discussion</h2>
                <div>
                    <button class="btn btn-glow-blue"><i class="fas fa-plus"></i> New Topic</button>
                </div>
            </div>

            <!-- Thread List -->
            <a href="#" class="forum-topic">
                <div class="topic-icon">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="topic-content">
                    <div class="topic-title">Which final boss took you the longest to beat?</div>
                    <div class="topic-meta">Started by <strong style="color:var(--text-main)">GamerDude99</strong> • 2 hours ago</div>
                </div>
                <div class="topic-stats" style="margin-left:auto;">
                    <div class="stat-item">
                        <div style="color:var(--neon-orange)">142</div>
                        <div>Replies</div>
                    </div>
                    <div class="stat-item" style="display:none; @media(min-width:768px){display:block;}">
                        <div style="font-size:0.9rem; font-weight:normal; max-width:150px; text-align:right;">
                            <span style="color:var(--text-muted)">Last post by</span> <strong style="color:var(--neon-blue)">X_Slayer</strong><br>
                            <span style="color:var(--text-muted); font-size:0.8rem;">10 minutes ago</span>
                        </div>
                    </div>
                </div>
            </a>

            <a href="#" class="forum-topic">
                <div class="topic-icon" style="background:rgba(255,0,127,0.1); color:var(--neon-pink)">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="topic-content">
                    <div class="topic-title">[Megathread] Expected E3 2026 Announcements</div>
                    <div class="topic-meta">Started by <strong style="color:var(--neon-pink)">Admin</strong> • 1 day ago</div>
                </div>
                <div class="topic-stats" style="margin-left:auto;">
                    <div class="stat-item">
                        <div style="color:var(--neon-orange)">3K</div>
                        <div>Replies</div>
                    </div>
                    <div class="stat-item" style="display:none; @media(min-width:768px){display:block;}">
                        <div style="font-size:0.9rem; font-weight:normal; max-width:150px; text-align:right;">
                            <span style="color:var(--text-muted)">Last post by</span> <strong style="color:var(--neon-blue)">ConsoleWarrior</strong><br>
                            <span style="color:var(--text-muted); font-size:0.8rem;">1 hour ago</span>
                        </div>
                    </div>
                </div>
            </a>

            <a href="#" class="forum-topic">
                <div class="topic-icon" style="background:rgba(255,170,0,0.1); color:var(--neon-orange)">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <div class="topic-content">
                    <div class="topic-title">Need help with the Water Temple in Zelda</div>
                    <div class="topic-meta">Started by <strong style="color:var(--text-main)">LostLink</strong> • 4 hours ago</div>
                </div>
                <div class="topic-stats" style="margin-left:auto;">
                    <div class="stat-item">
                        <div style="color:var(--neon-orange)">18</div>
                        <div>Replies</div>
                    </div>
                    <div class="stat-item" style="display:none; @media(min-width:768px){display:block;}">
                        <div style="font-size:0.9rem; font-weight:normal; max-width:150px; text-align:right;">
                            <span style="color:var(--text-muted)">Last post by</span> <strong style="color:var(--neon-blue)">Speedrunner</strong><br>
                            <span style="color:var(--text-muted); font-size:0.8rem;">2 hours ago</span>
                        </div>
                    </div>
                </div>
            </a>

            <a href="#" class="forum-topic">
                <div class="topic-icon" style="background:rgba(157,0,255,0.1); color:var(--neon-purple)">
                    <i class="fas fa-users"></i>
                </div>
                <div class="topic-content">
                    <div class="topic-title">LFG: Destiny 2 Raid tonight 8PM EST</div>
                    <div class="topic-meta">Started by <strong style="color:var(--text-main)">TitanSmash</strong> • 5 hours ago</div>
                </div>
                <div class="topic-stats" style="margin-left:auto;">
                    <div class="stat-item">
                        <div style="color:var(--neon-orange)">5</div>
                        <div>Replies</div>
                    </div>
                    <div class="stat-item" style="display:none; @media(min-width:768px){display:block;}">
                        <div style="font-size:0.9rem; font-weight:normal; max-width:150px; text-align:right;">
                            <span style="color:var(--text-muted)">Last post by</span> <strong style="color:var(--neon-blue)">WarlockMains</strong><br>
                            <span style="color:var(--text-muted); font-size:0.8rem;">4 hours ago</span>
                        </div>
                    </div>
                </div>
            </a>

        </div>

        <!-- Sidebar -->
        <div style="flex:1; min-width:300px; display:none; @media(min-width:900px){display:block;}">
            <div class="dashboard-card" style="margin-bottom:20px;">
                <h3 style="font-size:1.2rem; margin-bottom:20px; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:10px;">Categories</h3>
                <ul class="sidebar-menu">
                    <li><a href="#" class="active"><i class="fas fa-comments"></i> General Discussion</a></li>
                    <li><a href="#"><i class="fas fa-gamepad"></i> Game Specific</a></li>
                    <li><a href="#"><i class="fas fa-users"></i> LFG & Clans</a></li>
                    <li><a href="#"><i class="fas fa-cogs"></i> Tech Support</a></li>
                    <li><a href="#"><i class="fas fa-bullhorn"></i> Site News</a></li>
                </ul>
            </div>
            
            <div class="dashboard-card">
                <h3 style="font-size:1.2rem; margin-bottom:20px; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:10px;">Top Contributors</h3>
                <div style="display:flex; flex-direction:column; gap:15px;">
                    <div style="display:flex; align-items:center; gap:15px;">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=ff007f&color=fff&rounded=true" width="40" height="40" alt="Avatar">
                        <div>
                            <div style="font-weight:bold; color:var(--text-main);">Admin</div>
                            <div style="color:var(--text-muted); font-size:0.85rem;">14.2K Posts</div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:15px;">
                        <img src="https://ui-avatars.com/api/?name=ConsoleWarrior&background=00f0ff&color=fff&rounded=true" width="40" height="40" alt="Avatar">
                        <div>
                            <div style="font-weight:bold; color:var(--text-main);">ConsoleWarrior</div>
                            <div style="color:var(--text-muted); font-size:0.85rem;">8.9K Posts</div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:15px;">
                        <img src="https://ui-avatars.com/api/?name=Speedrunner&background=ffaa00&color=fff&rounded=true" width="40" height="40" alt="Avatar">
                        <div>
                            <div style="font-weight:bold; color:var(--text-main);">Speedrunner</div>
                            <div style="color:var(--text-muted); font-size:0.85rem;">5.4K Posts</div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

    </section>
</main>

<?php include 'includes/footer.php'; ?>
