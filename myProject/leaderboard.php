<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];


logActivity($conn, $user_id, 'view_leaderboard', "Viewed the top gamers leaderboard.");

$current_page = basename($_SERVER['PHP_SELF']);


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
	}


$leaderboard_query = "
    SELECT 
        u.user_id,
        u.username,
        COALESCE(SUM(ugp.hours_played), 0) AS total_hours,
        COUNT(ugp.game_id) AS total_games
    FROM user u
    LEFT JOIN user_game_progress ugp ON u.user_id = ugp.user_id
    GROUP BY u.user_id, u.username
    ORDER BY total_hours DESC, total_games DESC
";

$leaderboard_result = mysqli_query($conn, $leaderboard_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Playtime Leaderboard - Game Backlogged</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <style>
        body { background-color: #0b0e14; color: #e0e6ed; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
        #header, #header * { font-family: 'Press Start 2P', monospace !important; }
        
        .leaderboard-card {
            background: rgba(22, 28, 36, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 30px;
            max-width: 800px;
            margin: 40px auto;
        }

        .table-custom {
            background-color: #161c24;
            color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
            width: 100%;
            margin-top: 20px;
        }

        .table-custom th {
            background-color: #0d1117;
            border-bottom: 2px solid #ff0000;
            color: #ff0000;
            padding: 15px;
            font-size: 14px;
        }

        .table-custom td {
            padding: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            vertical-align: middle;
            font-size: 15px;
        }

        /* Top rank highlights */
        .rank-1 {
            background: rgba(255, 215, 0, 0.12) !important;
            border-left: 4px solid #ffd700;
        }

        .trophy-gold {
            font-size: 18px;
            margin-left: 6px;
            filter: drop-shadow(0 0 4px rgba(255, 215, 0, 0.6));
        }

        .badge-rank {
            font-weight: bold;
            display: inline-block;
            width: 28px;
            height: 28px;
            line-height: 28px;
            text-align: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .badge-rank-1 {
            background: #ffd700;
            color: #000;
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
        <div class="leaderboard-card">
            <h2 style="font-weight: bold; color: #ffffff; margin-bottom: 5px;">Top Gamers Leaderboard</h2>
            <p style="color: #8899a6; font-size: 14px;">Rankings based on total hours logged across all tracked games.</p>

            <table class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 10%; text-align: center;">Rank</th>
                        <th style="width: 45%;">User</th>
                        <th style="width: 25%;">Games Tracked</th>
                        <th style="width: 20%; text-align: right;">Total Playtime</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rank = 1;
                    if (mysqli_num_rows($leaderboard_result) > 0): 
                        while ($row = mysqli_fetch_assoc($leaderboard_result)): 
                            $is_top = ($rank === 1);
                    ?>
                        <tr class="<?php echo $is_top ? 'rank-1' : ''; ?>">
                            <td style="text-align: center;">
                                <span class="badge-rank <?php echo $is_top ? 'badge-rank-1' : ''; ?>">
                                    <?php echo $rank; ?>
                                </span>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                                <?php if ($is_top && (int)$row['total_hours'] > 0): ?>
                                    <span class="trophy-gold" title="Top Playtime Leader">🏆</span>
                                <?php endif; ?>
                            </td>
                            <td style="color: #8899a6;"><?php echo (int)$row['total_games']; ?> games</td>
                            <td style="text-align: right; font-weight: bold; color: <?php echo $is_top ? '#ffd700' : '#00e676'; ?>;">
                                <?php echo number_format((int)$row['total_hours']); ?> hrs
                            </td>
                        </tr>
                    <?php 
                            $rank++;
                        endwhile; 
                    else: 
                    ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #8899a6; padding: 30px;">No players found on the leaderboard.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>