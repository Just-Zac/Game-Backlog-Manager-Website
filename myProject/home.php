<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$current_page = basename($_SERVER['PHP_SELF']);


logActivity($conn, $user_id, 'view_home', 'Visited the home dashboard.');


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
}


$stats_q = mysqli_query($conn, "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN status = 'Playing' THEN 1 ELSE 0 END) as playing,
        SUM(CASE WHEN status = 'On-Hold' THEN 1 ELSE 0 END) as backlog
    FROM user_game_progress WHERE user_id = '$user_id'
");
$stats = mysqli_fetch_assoc($stats_q);


$games_q = mysqli_query($conn, "SELECT game_id, title, cover_url FROM games ORDER BY game_id DESC LIMIT 6");


$reviews_q = mysqli_query($conn, "
    SELECT r.*, g.title AS game_title, g.cover_url, u.username 
    FROM reviews r
    JOIN games g ON r.game_id = g.game_id
    JOIN user u ON r.user_id = u.user_id
    ORDER BY r.review_id DESC LIMIT 3
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Game Backlogged - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <style>
        body {
            background-color: #0b0e14;
            color: #e0e6ed;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        #header, #header * {
            font-family: 'Press Start 2P', monospace !important;
        }

        .hero-banner {
            padding: 30px 0 20px 0;
            text-align: center;
        }

        /* Top Stats Bar */
        .stats-bar {
            background: rgba(22, 28, 36, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            justify-content: space-around;
            margin-bottom: 40px;
        }
        .stat-item { text-align: center; }
        .stat-value { font-size: 24px; font-weight: bold; color: #00e676; }
        .stat-label { font-size: 12px; color: #8899a6; text-transform: uppercase; }

        /* Poster Grid */
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }

        .poster-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        /* Vertical Aspect Ratio Poster Cards (3:4 Ratio) */
		.poster-card {
			background: #161c24;
			border-radius: 10px;
			overflow: hidden;
			border: 1px solid rgba(255, 255, 255, 0.05);
			transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
			display: flex;
			flex-direction: column;
		}

		.poster-card:hover {
			transform: translateY(-5px);
			border-color: #00e676;
			box-shadow: 0 8px 20px rgba(0, 230, 118, 0.2);
		}

		.poster-wrapper {
			position: relative;
			width: 100%;
			aspect-ratio: 3 / 4; /* Keeps standard vertical poster dimensions */
			background-color: #161c24;
			overflow: hidden;
		}

		.poster-img {
			width: 100%;
			height: 100%;
			object-fit: cover; /* Ensures image covers nicely without distortion */
			object-position: top center; /* Focuses on top/center of key art */
		}

		.poster-title {
			padding: 10px;
			font-size: 13px;
			font-weight: bold;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
			color: #fff;
			background: #161c24;
		}
        /* Reviews Feed */
        .review-card {
            background: rgba(22, 28, 36, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            gap: 15px;
        }
        .review-thumb {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>
<body>

   
    <section id="header" style="background-color: #000000; padding: 15px 30px; border-bottom: 2px solid #ff0000;">
		<div class="row" style="display: flex; align-items: center;">  
			<div class="col-md-3" style="font-size: 18px; color: #ff0000; font-weight: bold;">Game Backlogged</div>
			<div class="col-md-9" style="text-align: right;"> 
				<a href="home.php" style="color: <?php echo ($current_page === 'home.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">HOME</a> 
				<a href="my_backlog.php" style="color: <?php echo ($current_page === 'my_backlog.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">MY BACKLOG</a> 
				<a href="collections.php" style="color: <?php echo ($current_page === 'collections.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">COLLECTIONS</a> 
				<a href="reviews.php" style="color: <?php echo ($current_page === 'reviews.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">REVIEWS</a> 
				<a href="journal.php" style="color: <?php echo ($current_page === 'journal.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">JOURNAL</a>
				<a href="submit_feedback.php" style="color: <?php echo ($current_page === 'submit_feedback.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">FEEDBACK</a>
				<a href="leaderboard.php" style="color: <?php echo ($current_page === 'leaderboard.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">LEADERBOARD</a>
				
				<?php if ($is_admin): ?>
					<a href="admin_feedback.php" style="color: <?php echo ($current_page === 'admin_feedback.php') ? '#ffffff' : '#00e676'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">ADMIN FEEDBACK</a> 
					<a href="add_game.php" style="color: <?php echo ($current_page === 'add_game.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">ADD GAME</a> 
					<a href="add_achievement.php" style="color: <?php echo ($current_page === 'add_achievement.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">ADD ACHIEVEMENT</a> 
				<?php else: ?>
					<a href="achievements.php" style="color: <?php echo ($current_page === 'achievements.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">ACHIEVEMENTS</a> 
				<?php endif; ?>

				<a href="profile.php" style="color: <?php echo ($current_page === 'profile.php') ? '#ffffff' : '#ff0000'; ?>; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">PROFILE</a> 
				<a href="logout.php" style="color: #ff0000; font-size: 11px; margin-left: 12px; text-decoration: none; text-transform: uppercase;">LOGOUT</a> 
			</div>
		</div>
	</section>

    <div class="container">
      
        <div class="hero-banner">
            <h3 style="color: #8899a6; font-size: 16px; margin-bottom: 5px;">Welcome back, <span style="color: #fff; font-weight: bold;"><?php echo htmlspecialchars($username); ?></span></h3>
            <p style="color: #657786; font-size: 13px;">Track, rate, and conquer your video game collection.</p>
        </div>

      
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-value"><?php echo (int)($stats['total'] ?? 0); ?></div>
                <div class="stat-label">Total Tracked</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" style="color: #00b0ff;"><?php echo (int)($stats['playing'] ?? 0); ?></div>
                <div class="stat-label">Currently Playing</div>
            </div>
            <div class="stat-item">
                <div class="stat-value"><?php echo (int)($stats['completed'] ?? 0); ?></div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" style="color: #ffb300;"><?php echo (int)($stats['backlog'] ?? 0); ?></div>
                <div class="stat-label">Backlog</div>
            </div>
        </div>

      
        <div class="section-title">RECENTLY ADDED GAMES</div>
        <div class="poster-grid">
            <?php if ($games_q && mysqli_num_rows($games_q) > 0): ?>
                <?php while ($g = mysqli_fetch_assoc($games_q)): 
                    $cover = !empty($g['cover_url']) ? $g['cover_url'] : 'https://placehold.co/300x420/161c24/00e676?text='.urlencode($g['title']);
                ?>
                   <div class="poster-card">
						<div class="poster-wrapper">
							<img src="<?php echo htmlspecialchars($cover); ?>" class="poster-img" alt="Cover" onerror="this.src='https://placehold.co/300x400/161c24/00e676?text=No+Cover';">
						</div>
						<div class="poster-title"><?php echo htmlspecialchars($g['title']); ?></div>
					</div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

  
        <div class="section-title">LATEST REVIEWS</div>
        <?php if ($reviews_q && mysqli_num_rows($reviews_q) > 0): ?>
            <?php while ($r = mysqli_fetch_assoc($reviews_q)): 
                $rev_cover = !empty($r['cover_url']) ? $r['cover_url'] : 'https://placehold.co/300x420/161c24/00e676?text=No+Cover';
            ?>
                <div class="review-card">
                    <img src="<?php echo htmlspecialchars($rev_cover); ?>" class="review-thumb" alt="Cover">
                    <div>
                        <div style="font-weight: bold; color: #00b0ff; font-size: 15px;">
                            <?php echo htmlspecialchars($r['game_title']); ?>
                        </div>
                        <div style="font-size: 12px; color: #8899a6; margin-bottom: 6px;">
                            Reviewed by <strong style="color: #fff;"><?php echo htmlspecialchars($r['username']); ?></strong>
                        </div>
                        <div style="color: #e0e6ed; font-size: 14px;">
                            "<?php echo htmlspecialchars($r['review_text'] ?? $r['content'] ?? ''); ?>"
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color: #8899a6;">No reviews posted yet.</p>
        <?php endif; ?>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>