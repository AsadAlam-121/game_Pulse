<?php include 'includes/header.php'; ?>

<main>
    <div class="page-header" style="background: linear-gradient(135deg, rgba(157, 0, 255, 0.1) 0%, rgba(11, 12, 16, 1) 100%);">
        <div class="container" style="position:relative; z-index:2">
            <h1 class="page-title" style="color:var(--neon-purple)">About Game Pulse</h1>
            <p class="page-subtitle">Built by gamers, for gamers. Discover the mission behind the ultimate game review platform.</p>
        </div>
    </div>

    <section class="container" style="max-width:1200px;">
        
        <div class="about-grid">
            <div>
                <h2 style="font-size:2.5rem; margin-bottom:20px; font-weight:900;"><span style="color:var(--neon-pink)">Our Mission</span></h2>
                <p style="color:var(--text-muted); font-size:1.1rem; line-height:1.8; margin-bottom:20px;">
                    Game Pulse was created with a simple idea: to provide a completely transparent, user-driven hub for gaming reviews and news. We were tired of subjective, paid corporate reviews dictating what makes a game good.
                </p>
                <p style="color:var(--text-muted); font-size:1.1rem; line-height:1.8; margin-bottom:30px;">
                    Through our platform, every gamer has a voice. The scoring system reflects the true pulse of the gaming community, blending expert insights with pure player sentiment to guide you to your next favorite adventure.
                </p>
                
                <div style="display:flex; gap:20px;">
                    <div style="background:var(--card-bg); padding:20px; border-radius:10px; border-left:4px solid var(--neon-blue); flex:1;">
                        <h4 style="font-size:1.5rem; color:var(--text-main); margin-bottom:5px;">500K+</h4>
                        <div style="color:var(--text-muted); font-size:0.9rem;">Active Users</div>
                    </div>
                    <div style="background:var(--card-bg); padding:20px; border-radius:10px; border-left:4px solid var(--neon-orange); flex:1;">
                        <h4 style="font-size:1.5rem; color:var(--text-main); margin-bottom:5px;">1.2M</h4>
                        <div style="color:var(--text-muted); font-size:0.9rem;">Reviews Posted</div>
                    </div>
                </div>
            </div>
            
            <div>
                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=1470&auto=format&fit=crop" class="about-img" alt="Gaming Setup">
            </div>
        </div>

        <div style="text-align:center; padding:60px 0; border-top:1px solid rgba(255,255,255,0.05); margin-top:40px;">
            <h2 style="font-size:2rem; margin-bottom:15px;">Meet The Founder</h2>
            <p style="color:var(--text-muted); max-width:600px; margin:0 auto; margin-bottom:40px;">The passionate gamer working behind the scenes to keep Game Pulse running 24/7.</p>
            
            <div style="display:flex; justify-content:center;">
                <div class="team-member" style="max-width:350px;">
                    <img src="https://ui-avatars.com/api/?name=Ahmii&background=00f0ff&color=fff&size=120" style="border-radius:50%; margin-bottom:20px; border:3px solid var(--neon-blue);" alt="Founder">
                    <h3 style="font-size:1.3rem; margin-bottom:5px;">Ahmii</h3>
                    <div style="color:var(--neon-blue); font-size:0.9rem; font-weight:bold; margin-bottom:15px; text-transform:uppercase;">Core Founder & Lead Dev</div>
                    <p style="color:var(--text-muted); font-size:0.9rem;">Specializes in building high-performance PHP backends and curating the ultimate game review platform.</p>
                </div>
            </div>
        </div>

    </section>
</main>

<?php include 'includes/footer.php'; ?>
