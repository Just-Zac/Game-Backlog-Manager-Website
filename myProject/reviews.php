<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];


logActivity($conn, $user_id, 'view_reviews', 'Viewed community reviews and the review submission form.');

$current_page = basename($_SERVER['PHP_SELF']);


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="utf-8"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <title>Game Reviews</title>
      <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
      <link href="css/bootstrap.min.css" rel="stylesheet"/>
      <link href="css/font-awesome.min.css" rel="stylesheet"/>
      <link href="css/main.css?v=3" rel="stylesheet"/> 
      <style>
        body {
            background-color: #0b0e14 !important;
            color: #e0e6ed;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
        }

        /* Review Container Card */
        .form-card-container {
            width: 90%;
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: rgba(22, 28, 36, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .form-card-container label {
            color: #8899a6;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: block;
        }

        /* Modernized Custom Form Selects and Inputs */
        .custom-input {
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 20px;
            background-color: #161c24;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 8px;
            color: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .custom-input:focus {
            border-color: #e91e63;
            box-shadow: 0 0 0 2px rgba(233, 30, 99, 0.2);
        }

        .custom-input option {
            background-color: #161c24;
            color: #ffffff;
        }

        /* Modernized Submit Button */
        .btn-submit-review {
            width: 100%;
            background: linear-gradient(135deg, #e91e63, #c2185b);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 14px;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: transform 0.15s ease, opacity 0.2s ease;
        }

        .btn-submit-review:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Admin Delete Button Styling */
        .btn-delete-review {
            background: rgba(255, 77, 77, 0.15);
            color: #ff4d4d;
            border: 1px solid #ff4d4d;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 11px;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
            display: inline-block;
            margin-left: 10px;
        }

        .btn-delete-review:hover {
            background: #ff4d4d;
            color: #ffffff;
            text-decoration: none;
        }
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
      
        <div class="form-card-container">
            <h3 style="color: #ffffff; text-align: center; margin-top: 0; margin-bottom: 24px; font-weight: bold;">WRITE A REVIEW</h3>
            
            <form action="insert_review.php" method="post">
                <label for="game_id">Select Game</label>
                <select name="game_id" id="game_id" class="custom-input" required>
                    <?php
              
                    $completed_games_query = "
                        SELECT g.game_id, g.title 
                        FROM user_game_progress ugp 
                        JOIN games g ON ugp.game_id = g.game_id 
                        WHERE ugp.user_id = '$user_id' AND LOWER(ugp.status) = 'completed'
                        ORDER BY g.title ASC
                    ";
                    $g_query = mysqli_query($conn, $completed_games_query);

                    if ($g_query && mysqli_num_rows($g_query) > 0) {
                        echo '<option value="" disabled selected>Choose a completed game...</option>';
                        while($g = mysqli_fetch_assoc($g_query)) {
                            echo "<option value='".$g['game_id']."'>".htmlspecialchars($g['title'])."</option>";
                        }
                    } else {
                        echo '<option value="" disabled selected>No completed games found in your backlog</option>';
                    }
                    ?>
                </select>

                <label for="score">Score Rating</label>
                <select name="score" id="score" class="custom-input" required>
                    <option value="10">10 / 10 - Masterpiece</option>
                    <option value="9">9 / 10 - Great</option>
                    <option value="8">8 / 10 - Very Good</option>
                    <option value="7">7 / 10 - Good</option>
                    <option value="6">6 / 10 - Fine</option>
                    <option value="5">5 / 10 - Average</option>
                    <option value="4">4 / 10 - Bad</option>
                    <option value="3">3 / 10 - Very Bad</option>
                    <option value="2">2 / 10 - Horrible</option>
                    <option value="1">1 / 10 - Appalling</option>
                </select>

                <label for="review_text">Review Comments</label>
                <textarea name="review_text" id="review_text" class="custom-input" rows="4" placeholder="Write your thoughts about the game..." required></textarea>

                <button type="submit" class="btn-submit-review">Submit Review</button>
            </form>
        </div>

  
        <h3 class="section-title" style="margin-top: 40px;">COMMUNITY REVIEWS</h3>

        <div id="reviews-container">
            <?php 
         
            $sql = "SELECT r.review_id, u.username, g.title, r.score, r.review_text 
                    FROM reviews r 
                    JOIN user u ON r.user_id = u.user_id 
                    JOIN games g ON r.game_id = g.game_id 
                    ORDER BY r.review_id DESC";
            $res = mysqli_query($conn, $sql);
            
            if ($res && mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
            ?>
                    <div class="review-card">
                        <div class="review-header">
                            <span class="game-title"><?php echo htmlspecialchars($row['title']); ?></span>
                            <div>
                                <span class="score-badge"><?php echo (int)$row['score']; ?>/10</span>
                                <?php if ($is_admin): ?>
                                    <a href="delete_review.php?review_id=<?php echo $row['review_id']; ?>" 
                                       class="btn-delete-review"
                                       onclick="return confirm('Are you sure you want to delete this review?');">
                                        Delete
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="review-meta">
                            <span class="user-name">@<?php echo htmlspecialchars($row['username']); ?></span>
                        </div>
                        <p class="review-text"><?php echo htmlspecialchars($row['review_text']); ?></p>
                    </div>
            <?php 
                }
            } else {
                echo "<p style='text-align: center; color: #8f93a2;'>No reviews submitted yet.</p>";
            }
            ?>
        </div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
  </body> 
</html>