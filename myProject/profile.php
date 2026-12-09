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


logActivity($conn, $user_id, 'view_profile', 'Viewed profile dashboard.');

$current_page = basename($_SERVER['PHP_SELF']);


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
}


$user_stmt = mysqli_prepare($conn, "SELECT bio, avatar_url, joined_date FROM user WHERE user_id = ?");
mysqli_stmt_bind_param($user_stmt, "i", $user_id);
mysqli_stmt_execute($user_stmt);
$user_res = mysqli_stmt_get_result($user_stmt);
$user_data = mysqli_fetch_assoc($user_res);

$bio = $user_data['bio'] ?? 'Gamer, backlog conqueror.';
$avatar = $user_data['avatar_url'] ?? 'img/default_avatar.png';
$joined = $user_data['joined_date'] ?? date('Y-m-d');


$stats_query = mysqli_query($conn, "
    SELECT 
        COUNT(*) as total_games,
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_count,
        SUM(CASE WHEN status = 'Playing' THEN 1 ELSE 0 END) as playing_count,
        SUM(CASE WHEN status = 'On-Hold' THEN 1 ELSE 0 END) as backlog_count,
        SUM(CASE WHEN hours_played IS NOT NULL THEN hours_played ELSE 0 END) as total_hours
    FROM user_game_progress 
    WHERE user_id = '$user_id'
");
$stats = mysqli_fetch_assoc($stats_query);

$total = $stats['total_games'] ?? 0;
$completed = $stats['completed_count'] ?? 0;
$playing = $stats['playing_count'] ?? 0;
$backlog = $stats['backlog_count'] ?? 0;
$total_hours = $stats['total_hours'] ?? 0;
$completion_rate = $total > 0 ? round(($completed / $total) * 100) : 0;


$ach_query = mysqli_query($conn, "SELECT COUNT(*) as ach_count FROM user_achievements WHERE user_id = '$user_id'");
$ach_data = mysqli_fetch_assoc($ach_query);
$unlocked_achievements = $ach_data['ach_count'] ?? 0;


$recent_ach = mysqli_query($conn, "
    SELECT a.achievement_name, g.title AS game_title
    FROM user_achievements ua
    JOIN achievements a ON ua.achievement_id = a.achievement_id
    JOIN games g ON a.game_id = g.game_id
    WHERE ua.user_id = '$user_id'
    LIMIT 3
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?php echo htmlspecialchars($username); ?> - Profile Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/main.css" rel="stylesheet"/> 
    <style>
        body {
            background-color: #0b0e14;
            color: #e0e6ed;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
        }
        #header, #header * {
            font-family: 'Press Start 2P', monospace !important;
        }
        .profile-card {
            background: rgba(22, 28, 36, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 30px;
            backdrop-filter: blur(10px);
            margin-bottom: 30px;
        }
        .stat-box {
            background: rgba(15, 20, 26, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s ease;
        }
        .stat-box:hover {
            transform: translateY(-4px);
            border-color: #00e676;
        }
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #00e676;
        }
        .stat-label {
            font-size: 13px;
            color: #8899a6;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 5px;
        }
        .progress {
            background-color: #1a2332;
            height: 12px;
            border-radius: 6px;
            overflow: hidden;
            margin-top: 10px;
        }
        .progress-bar {
            background-color: #00e676;
        }
        .badge-retro {
            background-color: #ff0000;
            color: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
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
        

        <div class="profile-card">
            <div class="row style="display: flex; align-items: center;">
                <div class="col-md-2 text-center">
                    <img src="<?php echo htmlspecialchars($avatar); ?>" 
						onerror="this.src='https://api.dicebear.com/7.x/bottts/svg?seed=<?php echo urlencode($username); ?>';" 
						style="width: 110px; height: 110px; border-radius: 50%; border: 3px solid #00e676; object-fit: cover;">
                </div>
                <div class="col-md-6">
                    <h2 style="margin: 0 0 8px 0; font-weight: bold; color: #ffffff;">
                        <?php echo htmlspecialchars($username); ?>
                    </h2>
                    <p style="color: #8899a6; margin-bottom: 12px; font-size: 14px;">
                        <?php echo htmlspecialchars($bio); ?>
                    </p>
                    <span class="badge-retro">Member Since <?php echo date('M Y', strtotime($joined)); ?></span>
                </div>
                <div class="col-md-4 text-right">
                    <div style="background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px;">
                        <div style="font-size: 13px; color: #8899a6; font-weight: bold;">BACKLOG COMPLETION</div>
                        <div style="font-size: 24px; font-weight: bold; color: #00e676; margin-top: 4px;">
                            <?php echo $completion_rate; ?>%
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: <?php echo $completion_rate; ?>%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    
        <h4 style="font-weight: bold; margin-bottom: 20px; color: #ffffff;">DASHBOARD STATS</h4>
        <div class="row" style="margin-bottom: 30px;">
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $total; ?></div>
                    <div class="stat-label">Total Games</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number" style="color: #00e676;"><?php echo $completed; ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number" style="color: #00b0ff;"><?php echo $playing; ?></div>
                    <div class="stat-label">Currently Playing</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number" style="color: #ffb300;"><?php echo $unlocked_achievements; ?></div>
                    <div class="stat-label">Trophies Earned</div>
                </div>
            </div>
        </div>
        
		
        <div class="profile-card">
            <h4 style="font-weight: bold; margin-bottom: 20px; color: #ffffff;">RECENT TROPHIES UNLOCKED</h4>
            <?php if (mysqli_num_rows($recent_ach) > 0): ?>
                <table class="table" style="color: #e0e6ed; margin-bottom: 0;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); color: #8899a6;">
                            <th>Game</th>
                            <th>Trophy Title</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($recent_ach)): ?>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td style="font-weight: bold; color: #00b0ff;"><?php echo htmlspecialchars($row['game_title']); ?></td>
                                <td style="color: #00e676;"><?php echo htmlspecialchars($row['achievement_name']); ?></td>
                                <td style="color: #8899a6; font-size: 13px;">Unlocked</td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #8899a6; margin: 0;">No trophies unlocked yet. Keep playing!</p>
            <?php endif; ?>
        </div>

    </div>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>