<?php include 'includes/header.php'; ?>

<main>
    <div class="page-header" style="background: linear-gradient(135deg, rgba(255, 0, 127, 0.1) 0%, rgba(11, 12, 16, 1) 100%);">
        <div class="container" style="position:relative; z-index:2">
            <h1 class="page-title" style="color:var(--neon-pink)">Latest News</h1>
            <p class="page-subtitle">Stay up to date with the gaming world. Breaking news, rumors, patch notes, and exclusive interviews.</p>
        </div>
    </div>

    <section class="container">
        
        <!-- Featured News -->
        <div style="background:var(--card-bg); border-radius:20px; border:1px solid rgba(255,0,127,0.3); overflow:hidden; display:flex; margin-bottom:50px; flex-wrap:wrap;">
            <div style="flex:2; min-width:300px;">
                <img src="assets/rdr2_banner.jpg" alt="Featured News" style="width:100%; height:100%; object-fit:cover; min-height:400px;">
            </div>
            <div style="flex:1; padding:40px; display:flex; flex-direction:column; justify-content:center; min-width:300px;">
                <span class="news-tag" style="margin-bottom:20px;">Exclusive First Look</span>
                <h2 style="font-size:2.5rem; line-height:1.2; font-weight:900; margin-bottom:20px;">
                    Rockstar's Next Masterpiece Announced
                </h2>
                <p style="color:var(--text-muted); font-size:1.1rem; margin-bottom:30px;">
                    The wait is over. During a surprise direct event, developers revealed the highly anticipated follow-up that fans have spent nearly a decade theorizing about.
                </p>
                <a href="#" class="btn btn-glow-pink" style="display:inline-block; text-align:center; padding:15px; background:var(--neon-pink); color:white; border:none;">READ FULL STORY</a>
            </div>
        </div>

        <div class="section-header">
            <h2>Recent Articles</h2>
        </div>

        <div class="news-grid">
            <!-- News Card 1 -->
            <a href="#" class="news-card" style="text-decoration:none;">
                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=1470&auto=format&fit=crop" alt="News Image" class="news-img">
                <div class="news-content">
                    <div class="news-meta">
                        <span class="news-tag" style="color:var(--neon-blue)">Esports</span>
                        <span>2 hours ago</span>
                    </div>
                    <h3 class="news-title">World Championship 2026 Concludes With a Massive Upset</h3>
                    <p style="color:var(--text-muted); font-size:0.9rem; flex:1;">
                        In what is being called the greatest finals of all time, the underdog team managed to sweep the defending champions...
                    </p>
                    <div style="margin-top:20px; font-weight:bold; color:var(--text-main);">Read more <i class="fas fa-arrow-right"></i></div>
                </div>
            </a>

            <!-- News Card 2 -->
            <a href="#" class="news-card" style="text-decoration:none;">
                <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=1471&auto=format&fit=crop" alt="News Image" class="news-img">
                <div class="news-content">
                    <div class="news-meta">
                        <span class="news-tag" style="color:var(--neon-orange)">Hardware</span>
                        <span>5 hours ago</span>
                    </div>
                    <h3 class="news-title">Next Generation Consoles: Specs Leak Online</h3>
                    <p style="color:var(--text-muted); font-size:0.9rem; flex:1;">
                        Leaked documents suggest a massive jump in processing power and native 8K support for the next line of home consoles...
                    </p>
                    <div style="margin-top:20px; font-weight:bold; color:var(--text-main);">Read more <i class="fas fa-arrow-right"></i></div>
                </div>
            </a>

            <!-- News Card 3 -->
            <a href="#" class="news-card" style="text-decoration:none;">
                <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=1471&auto=format&fit=crop" alt="News Image" class="news-img">
                <div class="news-content">
                    <div class="news-meta">
                        <span class="news-tag" style="color:var(--neon-purple)">Updates</span>
                        <span>1 day ago</span>
                    </div>
                    <h3 class="news-title">Massive Expansion Drops for Call of Duty</h3>
                    <p style="color:var(--text-muted); font-size:0.9rem; flex:1;">
                        Patch notes are live for the upcoming season, bringing 5 new multiplayer maps, a new zombies experience, and major weapon balancing...
                    </p>
                    <div style="margin-top:20px; font-weight:bold; color:var(--text-main);">Read more <i class="fas fa-arrow-right"></i></div>
                </div>
            </a>

            <!-- News Card 4 -->
            <a href="#" class="news-card" style="text-decoration:none;">
                <img src="https://images.unsplash.com/photo-1552820728-8b83bb6b773f?q=80&w=1470&auto=format&fit=crop" alt="News Image" class="news-img">
                <div class="news-content">
                    <div class="news-meta">
                        <span class="news-tag" style="color:var(--neon-pink)">Rumors</span>
                        <span>1 day ago</span>
                    </div>
                    <h3 class="news-title">Is Bloodborne Remaster Finally Happening?</h3>
                    <p style="color:var(--text-muted); font-size:0.9rem; flex:1;">
                        A reliable insider has hinted that a highly requested FromSoftware classic might be getting a 60fps patch and PC port very soon...
                    </p>
                    <div style="margin-top:20px; font-weight:bold; color:var(--text-main);">Read more <i class="fas fa-arrow-right"></i></div>
                </div>
            </a>
        </div>
        
    </section>
</main>

<?php include 'includes/footer.php'; ?>
