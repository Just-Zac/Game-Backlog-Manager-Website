<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];


logActivity($conn, $user_id, 'view_users', 'Viewed the complete registered users list.');

$current_page = basename($_SERVER['PHP_SELF']);


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
}


$query = "SELECT user_id, username, email, role FROM user ORDER BY user_id ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>All Users</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/main.css?v=3" rel="stylesheet"/> 
    <style>
        body {
            background-color: #0b0e14 !important;
            color: #e0e6ed;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
        }

        .content-card {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background: rgba(22, 28, 36, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .custom-table th {
            background-color: #161c24;
            color: #8899a6;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 14px;
            text-align: left;
            border-bottom: 2px solid rgba(255, 255, 255, 0.08);
        }

        .custom-table td {
            padding: 14px;
            color: #e0e6ed;
            font-size: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .custom-table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .role-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .role-admin { background: rgba(0, 230, 118, 0.2); color: #00e676; border: 1px solid rgba(0, 230, 118, 0.4); }
        .role-general { background: rgba(0, 176, 255, 0.2); color: #00b0ff; border: 1px solid rgba(0, 176, 255, 0.4); }
    </style>
</head>
<body>

    <!-- Header Navigation -->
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
        <div class="content-card">
            <h3 style="color: #ffffff; text-align: center; margin-top: 0; margin-bottom: 24px; font-weight: bold;">ALL USERS LIST</h3>
            
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>User Name</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): 
                            $role_class = (strtolower($row['role']) === 'admin') ? 'role-admin' : 'role-general';
                        ?>
                            <tr>
                                <td style="color: #8899a6; font-size: 13px;"><?php echo (int)$row['user_id']; ?></td>
                                <td style="font-weight: bold; color: #ffffff;"><?php echo htmlspecialchars($row['username']); ?></td>
                                <td style="color: #e0e6ed;"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><span class="role-badge <?php echo $role_class; ?>"><?php echo htmlspecialchars($row['role']); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #8899a6; padding: 30px;">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>