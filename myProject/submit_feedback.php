<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$error = "";


logActivity($conn, $user_id, 'view_submit_feedback', 'Viewed feedback submission form.');


$current_page = basename($_SERVER['PHP_SELF']);


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category']);
    $subject = trim($_POST['subject']);
    $feedback_msg = trim($_POST['message']);

    if (!empty($category) && !empty($subject) && !empty($feedback_msg)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO feedback (user_id, category, subject, message) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $user_id, $category, $subject, $feedback_msg);
        if (mysqli_stmt_execute($stmt)) {
         
            logActivity($conn, $user_id, 'submit_feedback', "Submitted $category feedback: $subject");
            $message = "Thank you! Your feedback has been submitted successfully.";
        } else {
            $error = "Failed to submit feedback. Please try again.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Submit Feedback - Game Backlogged</title>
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
		.feedback-card {
			background: rgba(22, 28, 36, 0.85);
			border: 1px solid rgba(255, 255, 255, 0.08);
			border-radius: 16px;
			padding: 30px;
			max-width: 550px;
			margin: 50px auto;
		}
		label { 
			color: #8899a6; 
			font-size: 13px; 
			font-weight: bold; 
			margin-top: 15px; 
			margin-bottom: 5px; 
			display: block;
		}
		/* Fix input, select, and textarea text clipping & styling */
		.form-control {
			background-color: #161c24 !important;
			border: 1px solid rgba(255, 255, 255, 0.15) !important;
			color: #ffffff !important;
			border-radius: 8px;
			padding: 12px 15px !important;
			font-size: 14px !important;
			line-height: 1.5 !important;
			height: auto !important;
			font-family: inherit !important; /* Prevents inherit from Press Start 2P */
		}
		.form-control:focus {
			border-color: #00e676 !important;
			box-shadow: 0 0 8px rgba(0, 230, 118, 0.3) !important;
		}
		/* Fix dropdown option background and text color */
		select.form-control option {
			background-color: #161c24 !important;
			color: #ffffff !important;
			padding: 10px;
		}
		/* Make placeholder text bright enough to see clearly */
		::placeholder {
			color: #718290 !important;
			opacity: 1 !important;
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
			</div>
		</div>
	</section>

    <div class="container">
        <div class="feedback-card">
            <h3 style="font-weight: bold; color: #ffffff; margin-bottom: 10px;">Submit Feedback</h3>
            <p style="color: #8899a6; font-size: 14px; margin-bottom: 20px;">Have a feature request or bug report? Let us know!</p>

            <?php if (!empty($message)): ?>
                <div class="alert alert-success" style="background: rgba(0, 230, 118, 0.1); border: 1px solid #00e676; color: #00e676;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" style="background: rgba(255, 0, 0, 0.1); border: 1px solid #ff0000; color: #ff0000;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="submit_feedback.php">
                <label>Category</label>
                <select name="category" class="form-control">
                    <option value="Feature Request">Feature Request</option>
                    <option value="Bug Report">Bug Report</option>
                    <option value="General Feedback">General Feedback</option>
                </select>

                <label>Subject</label>
                <input type="text" name="subject" class="form-control" placeholder="Brief description..." required>

                <label>Feedback Message</label>
                <textarea name="message" class="form-control" rows="5" placeholder="Details about your feedback..." required></textarea>

                <div style="margin-top: 25px; display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success" style="font-weight: bold; flex-grow: 1;">SUBMIT</button>
                    <a href="home.php" class="btn btn-secondary" style="font-weight: bold;">CANCEL</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>