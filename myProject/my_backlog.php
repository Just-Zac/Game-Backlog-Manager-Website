<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];


logActivity($conn, $user_id, 'view_backlog', 'Viewed their game backlog grid.');


$current_page = basename($_SERVER['PHP_SELF']);


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
}



$query = "
    SELECT ugp.*, 
           g.title AS game_title, 
           g.cover_url,
           COALESCE(
               (SELECT GROUP_CONCAT(p.platform_name SEPARATOR ', ')
                FROM game_platform gp 
                JOIN platform p ON gp.platform_id = p.platform_id 
                WHERE gp.game_id = ugp.game_id), 
               'PC'
           ) AS display_platform
    FROM user_game_progress ugp 
    JOIN games g ON ugp.game_id = g.game_id 
    WHERE ugp.user_id = '$user_id'
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>My Backlog Grid</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/main.css?v=2" rel="stylesheet"/> 
    <style>
        body {
            background-color: #0b0e14;
            color: #e0e6ed;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
        }
        #header, #header * {
            font-family: 'Press Start 2P', monospace !important;
        }

      
        .poster-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 24px;
            margin-top: 30px;
        }

        .poster-card {
            background: rgba(22, 28, 36, 0.85);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .poster-card:hover {
            transform: translateY(-7px);
            border-color: #00e676;
            box-shadow: 0 10px 25px rgba(0, 230, 118, 0.25);
        }

        .poster-wrapper {
            position: relative;
            width: 100%;
            padding-top: 140%; /* 5:7 Poster aspect ratio */
            overflow: hidden;
            background-color: #161c24;
        }

        .poster-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .status-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
        }

        .badge-completed { background: rgba(0, 230, 118, 0.9); color: #000; }
        .badge-playing { background: rgba(0, 176, 255, 0.9); color: #000; }
        .badge-on-hold { background: rgba(255, 179, 0, 0.9); color: #000; }
        .badge-dropped { background: rgba(244, 67, 54, 0.9); color: #fff; }

        .card-details {
            padding: 14px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            justify-content: space-between;
        }

        .game-title {
            font-size: 15px;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Platform Badge Styling */
        .platform-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.08);
            color: #a0a5b5;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            width: fit-content;
        }

        .meta-info {
            font-size: 12px;
            color: #8899a6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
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

   
    <div class="container" style="margin-top: 40px; margin-bottom: 50px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-weight: bold; color: #ffffff; margin: 0;">MY BACKLOG GRID</h3>
            <a href="add_to_backlog.php" class="btn btn-success" style="font-size: 13px; font-weight: bold; border-radius: 6px;">+ ADD GAME</a>
        </div>

  
        <div class="poster-grid">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    $status = $row['status'] ?? 'On-Hold';
                    $badge_class = 'badge-on-hold';
                    if ($status === 'Completed') $badge_class = 'badge-completed';
                    if ($status === 'Playing') $badge_class = 'badge-playing';
                    if ($status === 'Dropped') $badge_class = 'badge-dropped';
                    
                    $cover = !empty($row['cover_url']) ? $row['cover_url'] : 'https://via.placeholder.com/300x400/161c24/00e676?text=No+Cover';
                ?>
                    <div class="poster-card">
                        <div class="poster-wrapper">
                            <img src="<?php echo htmlspecialchars($cover); ?>" 
                                alt="<?php echo htmlspecialchars($row['game_title']); ?>" 
                                class="poster-img"
                                onerror="this.src='https://placehold.co/300x420/161c24/00e676?text=<?php echo urlencode($row['game_title']); ?>';">
                            <span class="status-badge <?php echo $badge_class; ?>">
                                <?php echo htmlspecialchars($status); ?>
                            </span>
                        </div>
                        <div class="card-details">
							<div>
								<div class="game-title" title="<?php echo htmlspecialchars($row['game_title']); ?>">
									<?php echo htmlspecialchars($row['game_title']); ?>
								</div>
								
								
								<div class="platform-container" style="display: flex; flex-wrap: wrap; gap: 4px; margin-top: 4px;">
									<?php 
									$platforms = explode(',', $row['display_platform']);
									foreach ($platforms as $platform): 
										$p_name = trim($platform);
										if (!empty($p_name)):
									?>
										<span class="platform-badge"><?php echo htmlspecialchars($p_name); ?></span>
									<?php 
										endif;
									endforeach; 
									?>
								</div>
							</div>

							<div class="meta-info">
								<span style="color: #8899a6; font-size: 12px;"><?php echo (int)($row['hours_played'] ?? 0); ?> hrs</span>
								<a href="edit_game.php?game_id=<?php echo $row['game_id']; ?>" style="color: #00b0ff; text-decoration: none; font-size: 12px; font-weight: bold;">Edit</a>
							</div>
						</div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; color: #8899a6; text-align: center; padding: 40px;">
                    No games in your backlog yet! Click "+ ADD GAME" to get started.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>