<?php
session_start();
require_once('DBConnect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$current_page = basename($_SERVER['PHP_SELF']);


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
	}

if (!$user_data || strtolower($user_data['role']) !== 'admin') {
    header("Location: home.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback_id'], $_POST['status'])) {
    $fb_id = (int)$_POST['feedback_id'];
    $new_status = $_POST['status'];
    $stmt = mysqli_prepare($conn, "UPDATE feedback SET status = ? WHERE feedback_id = ?");
    mysqli_stmt_bind_param($stmt, "si", $new_status, $fb_id);
    mysqli_stmt_execute($stmt);
}


$query = "
    SELECT f.*, u.username 
    FROM feedback f
    JOIN user u ON f.user_id = u.user_id
    ORDER BY f.created_at DESC
";
$feedbacks = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Feedback Dashboard - Game Backlogged</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <style>
        body { background-color: #0b0e14; color: #e0e6ed; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
        #header, #header * { font-family: 'Press Start 2P', monospace !important; }
        .table-custom {
            background-color: #161c24;
            color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .table-custom th {
            background-color: #0d1117;
            border-bottom: 2px solid #ff0000;
            color: #ff0000;
            padding: 15px;
        }
        .table-custom td {
            padding: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            vertical-align: middle;
        }
        .badge-pending { background-color: #ff9800; color: #000; padding: 5px 10px; border-radius: 6px; font-weight: bold; }
        .badge-reviewed { background-color: #00b0ff; color: #000; padding: 5px 10px; border-radius: 6px; font-weight: bold; }
        .badge-resolved { background-color: #00e676; color: #000; padding: 5px 10px; border-radius: 6px; font-weight: bold; }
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
			</div>
		</div>
	</section>

    <div class="container" style="margin-top: 40px; margin-bottom: 50px;">
        <h2 style="font-weight: bold; color: #ffffff; margin-bottom: 25px;">User Feedback Submissions</h2>

        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Category</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($feedbacks) > 0): ?>
                        <?php while ($fb = mysqli_fetch_assoc($feedbacks)): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($fb['username']); ?></strong></td>
                                <td><span style="color: #00b0ff;"><?php echo htmlspecialchars($fb['category']); ?></span></td>
                                <td><strong><?php echo htmlspecialchars($fb['subject']); ?></strong></td>
                                <td style="max-width: 300px; color: #8899a6;"><?php echo nl2br(htmlspecialchars($fb['message'])); ?></td>
                                <td style="font-size: 12px; color: #8899a6;"><?php echo date("M d, Y", strtotime($fb['created_at'])); ?></td>
                                <td>
                                    <?php 
                                        $s = $fb['status'];
                                        $cls = ($s === 'Resolved') ? 'badge-resolved' : (($s === 'Reviewed') ? 'badge-reviewed' : 'badge-pending');
                                    ?>
                                    <span class="<?php echo $cls; ?>"><?php echo $s; ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="admin_feedback.php" style="display: inline;">
                                        <input type="hidden" name="feedback_id" value="<?php echo $fb['feedback_id']; ?>">
                                        <select name="status" onchange="this.form.submit()" style="background: #0d1117; color: #fff; border: 1px solid #444; border-radius: 4px; padding: 4px;">
                                            <option value="Pending" <?php if ($fb['status'] === 'Pending') echo 'selected'; ?>>Pending</option>
                                            <option value="Reviewed" <?php if ($fb['status'] === 'Reviewed') echo 'selected'; ?>>Reviewed</option>
                                            <option value="Resolved" <?php if ($fb['status'] === 'Resolved') echo 'selected'; ?>>Resolved</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #8899a6; padding: 30px;">No feedback submissions yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>