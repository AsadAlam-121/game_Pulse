
CREATE DATABASE IF NOT EXISTS game_pulse;
USE game_pulse;


DROP TABLE IF EXISTS game_platforms;
DROP TABLE IF EXISTS games;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Games table
CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    score DECIMAL(3,1) NOT NULL,
    score_color VARCHAR(20) NOT NULL,
    stars DECIMAL(2,1) NOT NULL,
    desc_text TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    border_color VARCHAR(20) NOT NULL
);


CREATE TABLE IF NOT EXISTS game_platforms (
    game_id INT NOT NULL,
    platform_name VARCHAR(20) NOT NULL,
    PRIMARY KEY(game_id, platform_name),
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
);


INSERT INTO games (id, title, score, score_color, stars, desc_text, image, border_color) VALUES
(1, 'Elden Ring', 10.0, 'blue', 5.0, 'Elden Ring is a massive, incredibly rewarding action RPG. FromSoftware has taken the core mechanics of Dark Souls and translated them into an open world that is absolutely brimming with secrets, dangers, and stunning vistas. A true masterpiece of game design.', 'https://upload.wikimedia.org/wikipedia/en/b/b9/Elden_Ring_Box_art.jpg', 'blue'),
(2, 'Baldur''s Gate 3', 10.0, 'blue', 5.0, 'An absolute landmark achievement in the CRPG genre. Baldur''s Gate 3 brings the depth of Dungeons & Dragons to life with unparalleled reactivity, a phenomenal cast of characters, and a staggering amount of choice and consequence.', 'https://upload.wikimedia.org/wikipedia/en/1/12/Baldur%27s_Gate_3_cover_art.jpg', 'blue'),
(3, 'God of War Ragnarök', 9.5, 'purple', 5.0, 'A monumental achievement that improves on its predecessor in almost every way. Ragnarök delivers a breathtaking, emotional conclusion to Kratos and Atreus'' Norse saga, backed by best-in-class combat and stunning presentation.', 'https://upload.wikimedia.org/wikipedia/en/e/ee/God_of_War_Ragnar%C3%B6k_cover.jpg', 'purple'),
(4, 'Cyberpunk 2077', 9.0, 'pink', 4.5, 'With the Phantom Liberty expansion and standard updates, Cyberpunk 2077 has finally become the incredible, immersive sci-fi RPG it was always meant to be. Night City is one of the most compelling virtual locations ever built.', 'https://upload.wikimedia.org/wikipedia/en/9/9f/Cyberpunk_2077_box_art.jpg', 'pink'),
(5, 'Zelda: Tears of the Kingdom', 10.0, 'orange', 5.0, 'Tears of the Kingdom somehow expands upon the masterpiece that was Breath of the Wild, introducing physics-based building mechanics that fundamentally change how you interact with the world. A triumph of emergent gameplay.', 'https://upload.wikimedia.org/wikipedia/en/f/fb/The_Legend_of_Zelda_Tears_of_the_Kingdom_cover.jpg', 'orange'),
(6, 'Ghost of Tsushima', 9.0, 'orange', 4.5, 'Ghost of Tsushima is a breathtaking samurai epic. The island of Tsushima is gorgeous to explore, and the combat is incredibly satisfying and cinematic.', 'https://steamcdn-a.akamaihd.net/steam/apps/2215430/library_600x900_2x.jpg', 'orange');

INSERT INTO game_platforms (game_id, platform_name) VALUES
(1, 'PS5'), (1, 'PC'), (1, 'Xbox'),
(2, 'PS5'), (2, 'PC'), (2, 'Xbox'),
(3, 'PS5'),
(4, 'PS5'), (4, 'PC'), (4, 'Xbox'),
(5, 'Switch'),
(6, 'PS5');
