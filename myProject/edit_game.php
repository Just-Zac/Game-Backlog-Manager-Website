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
$current_page = basename($_SERVER['PHP_SELF']);


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
}

if (!isset($_GET['game_id']) && !isset($_POST['game_id'])) {
    header("Location: my_backlog.php");
    exit();
}

$game_id = isset($_GET['game_id']) ? (int)$_GET['game_id'] : (int)$_POST['game_id'];


$title_q = mysqli_query($conn, "SELECT title FROM games WHERE game_id = '$game_id'");
$title_data = mysqli_fetch_assoc($title_q);
$game_title = $title_data['title'] ?? 'a game';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $hours_played = (int)$_POST['hours_played'];

  
    $update_progress = mysqli_prepare($conn, "
        UPDATE user_game_progress 
        SET status = ?, hours_played = ? 
        WHERE user_id = ? AND game_id = ?
    ");
    mysqli_stmt_bind_param($update_progress, "siii", $status, $hours_played, $user_id, $game_id);
    $exec1 = mysqli_stmt_execute($update_progress);
    
    if ($exec1) {
        $message = "Game details updated successfully!";

      
        $log_desc = "Updated <strong>" . htmlspecialchars($game_title) . "</strong>: Set status to <em>" . htmlspecialchars($status) . "</em> (" . $hours_played . " hrs logged).";
        logActivity($conn, $user_id, 'progress_update', $log_desc);
    } else {
        $message = "Error updating game details.";
    }
}


$query = "
    SELECT g.title, ugp.status, ugp.hours_played 
    FROM games g
    JOIN user_game_progress ugp ON g.game_id = ugp.game_id
    WHERE ugp.user_id = '$user_id' AND ugp.game_id = '$game_id'
";
$result = mysqli_query($conn, $query);
$game = mysqli_fetch_assoc($result);

if (!$game) {
    header("Location: my_backlog.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Edit <?php echo htmlspecialchars($game['title']); ?></title>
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
        .edit-card {
            background: rgba(22, 28, 36, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 30px;
            max-width: 500px;
            margin: 60px auto;
        }
        label { 
            color: #8899a6; 
            font-size: 13px; 
            font-weight: bold; 
            margin-top: 15px; 
            margin-bottom: 5px; 
            display: block;
        }
        .form-control {
            background-color: #161c24 !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            border-radius: 8px;
            padding: 12px 15px !important;
            font-size: 14px !important;
            line-height: 1.5 !important;
            height: auto !important;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
        }
        .form-control:focus {
            border-color: #00e676 !important;
            box-shadow: 0 0 8px rgba(0, 230, 118, 0.3) !important;
        }
        select.form-control option {
            background-color: #161c24 !important;
            color: #ffffff !important;
            padding: 10px;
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
            </div>
        </div>
    </section>

    <div class="container">
        <div class="edit-card">
            <h3 style="font-weight: bold; color: #ffffff; margin-bottom: 20px;">
                Edit: <?php echo htmlspecialchars($game['title']); ?>
            </h3>

            <?php if (!empty($message)): ?>
                <div class="alert alert-success" style="background: rgba(0, 230, 118, 0.1); border: 1px solid #00e676; color: #00e676;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="edit_game.php">
                <input type="hidden" name="game_id" value="<?php echo $game_id; ?>">

                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Playing" <?php if ($game['status'] === 'Playing') echo 'selected'; ?>>Playing</option>
                    <option value="Completed" <?php if ($game['status'] === 'Completed') echo 'selected'; ?>>Completed</option>
                    <option value="On-Hold" <?php if ($game['status'] === 'On-Hold') echo 'selected'; ?>>On-Hold</option>
                    <option value="Dropped" <?php if ($game['status'] === 'Dropped') echo 'selected'; ?>>Dropped</option>
                </select>

                <label>Hours Played</label>
                <input type="number" name="hours_played" class="form-control" value="<?php echo (int)$game['hours_played']; ?>" min="0">

                <div style="margin-top: 25px; display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success" style="font-weight: bold; flex-grow: 1;">SAVE CHANGES</button>
                    <a href="my_backlog.php" class="btn btn-secondary" style="font-weight: bold;">CANCEL</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>