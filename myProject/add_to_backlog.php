<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];


logActivity($conn, $user_id, 'view_add_to_backlog', 'Viewed the form to add a game to their backlog.');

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
    <title>Add Game to Backlog</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/main.css" rel="stylesheet"/> 
    <style>
        body {
            background-color: #0b0e14 !important;
            color: #e0e6ed;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
        }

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
            border-color: #00e676;
            box-shadow: 0 0 0 2px rgba(0, 230, 118, 0.2);
        }

        .custom-input option {
            background-color: #161c24;
            color: #ffffff;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #00e676, #00b0ff);
            color: #000000;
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

        .btn-submit:hover {
            opacity: 0.9;
            transform: translateY(-2px);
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
        <div class="form-card-container">
            <h3 style="color: #ffffff; text-align: center; margin-top: 0; margin-bottom: 24px; font-weight: bold;">ADD GAME TO MY BACKLOG</h3>
            
            <form action="update_backlog.php" method="post">
                <label for="game_id">Select Game</label>
                <select name="game_id" id="game_id" class="custom-input" required>
                    <option value="" disabled selected>Select a game to log...</option>
                    <?php
                    $g_query = mysqli_query($conn, "SELECT game_id, title FROM games ORDER BY title ASC");
                    while($g = mysqli_fetch_assoc($g_query)) {
                        echo "<option value='".$g['game_id']."'>".htmlspecialchars($g['title'])."</option>";
                    }
                    ?>
                </select>

                <label for="status">Play Status</label>
                <select name="status" id="status" class="custom-input" required>
                    <option value="Playing">Playing</option>
                    <option value="Completed">Completed</option>
                    <option value="On Hold">On Hold</option>
                    <option value="Dropped">Dropped</option>
                    <option value="Plan to Play">Plan to Play</option>
                </select>

                <label for="ownership">Ownership</label>
                <select name="ownership" id="ownership" class="custom-input">
                    <option value="Owned">Owned</option>
                    <option value="Wishlist">Wishlist</option>
                    <option value="Subscription">Subscription / Rented</option>
                </select>

                <label for="priority">Priority</label>
                <select name="priority" id="priority" class="custom-input">
                    <option value="High">High</option>
                    <option value="Medium" selected>Medium</option>
                    <option value="Low">Low</option>
                </select>

                <label for="hours">Hours Played</label>
                <input type="number" name="hours" id="hours" class="custom-input" value="0" min="0" required>

                <button type="submit" class="btn-submit">Add To My Backlog</button>
            </form>
        </div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body> 
</html>