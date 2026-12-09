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

$current_page = basename($_SERVER['PHP_SELF']);


if (!isset($is_admin)) {
    $user_res = mysqli_query($conn, "SELECT role FROM user WHERE user_id = '$user_id'");
    $user_data = mysqli_fetch_assoc($user_res);
    $is_admin = ($user_data && strtolower($user_data['role']) === 'admin');
	}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_collection') {
    $collection_name = trim($_POST['collection_name']);
    if (!empty($collection_name)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO collections (user_id, collection_name) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "is", $user_id, $collection_name);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Collection created successfully!";
        
            logActivity($conn, $user_id, 'collection_create', "Created collection: <strong>" . htmlspecialchars($collection_name) . "</strong>.");
        } else {
            $error = "Failed to create collection or collection already exists.";
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_game') {
    $collection_id = (int)$_POST['collection_id'];
    $game_id = (int)$_POST['game_id'];

    if ($collection_id > 0 && $game_id > 0) {
        $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO collection_games (collection_id, game_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ii", $collection_id, $game_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Game added to collection!";

        
            $info_stmt = mysqli_prepare($conn, "
                SELECT c.collection_name, g.title 
                FROM collections c, games g 
                WHERE c.collection_id = ? AND g.game_id = ?
            ");
            mysqli_stmt_bind_param($info_stmt, "ii", $collection_id, $game_id);
            mysqli_stmt_execute($info_stmt);
            $info_res = mysqli_stmt_get_result($info_stmt);
            $info = mysqli_fetch_assoc($info_res);

            if ($info) {
                logActivity($conn, $user_id, 'collection_add_game', "Added <strong>" . htmlspecialchars($info['title']) . "</strong> to collection <strong>" . htmlspecialchars($info['collection_name']) . "</strong>.");
            }
        } else {
            $error = "Failed to add game to collection.";
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_collection') {
    $collection_id = (int)$_POST['collection_id'];

    if ($collection_id > 0) {
     
        $c_stmt = mysqli_prepare($conn, "SELECT collection_name FROM collections WHERE collection_id = ? AND user_id = ?");
        mysqli_stmt_bind_param($c_stmt, "ii", $collection_id, $user_id);
        mysqli_stmt_execute($c_stmt);
        $c_res = mysqli_stmt_get_result($c_stmt);
        $col_info = mysqli_fetch_assoc($c_res);

       
        mysqli_query($conn, "DELETE FROM collection_games WHERE collection_id = '$collection_id'");
       
        $stmt = mysqli_prepare($conn, "DELETE FROM collections WHERE collection_id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $collection_id, $user_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Collection deleted successfully!";
            if ($col_info) {
                logActivity($conn, $user_id, 'collection_delete', "Deleted collection <strong>" . htmlspecialchars($col_info['collection_name']) . "</strong>.");
            }
        } else {
            $error = "Failed to delete collection.";
        }
    }
}


$collections_query = "
    SELECT c.collection_id, c.collection_name, 
           COUNT(cg.game_id) AS game_count
    FROM collections c
    LEFT JOIN collection_games cg ON c.collection_id = cg.collection_id
    WHERE c.user_id = '$user_id'
    GROUP BY c.collection_id, c.collection_name
    ORDER BY c.collection_id DESC
";
$collections_result = mysqli_query($conn, $collections_query);


$games_query = "
    SELECT g.game_id, g.title 
    FROM games g
    JOIN user_game_progress ugp ON g.game_id = ugp.game_id
    WHERE ugp.user_id = '$user_id'
    ORDER BY g.title ASC
";
$user_games = mysqli_query($conn, $games_query);
$games_list = mysqli_fetch_all($user_games, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>My Collections - Game Backlogged</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <style>
        body { 
            background-color: #0b0e14; 
            color: #e0e6ed; 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
        }
        #header, #header * { font-family: 'Press Start 2P', monospace !important; }

        .overlay-container {
            min-height: calc(100vh - 70px);
            padding: 40px 20px;
        }

        .action-card {
            background: rgba(22, 28, 36, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
        }

        /* Input typography fix */
        .form-control {
            background-color: #161c24 !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            border-radius: 8px;
            padding: 10px 14px !important;
            font-size: 14px !important;
            line-height: 1.5 !important;
            height: auto !important;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
        }
        select.form-control option { background-color: #161c24 !important; color: #ffffff !important; }

        /* Grid */
        .collection-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 25px;
        }

        .collection-card {
            background: rgba(22, 28, 36, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 15px;
            position: relative;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        .collection-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 0, 0, 0.4);
        }

        /* Stack container */
        .poster-stack {
            display: flex;
            height: 140px;
            border-radius: 8px;
            overflow: hidden;
            background: #090c10;
            margin-bottom: 12px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            gap: 2px;
        }

        /* Individual poster card with graphic background & text overlay */
        .retro-poster {
            flex: 1;
            position: relative;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 8px 4px;
            border-right: 1px solid rgba(0, 0, 0, 0.4);
            background-size: 60px 60px;
            background-repeat: no-repeat;
            background-position: center 30%;
            overflow: hidden;
            transition: flex 0.2s ease, filter 0.2s ease;
        }

        .retro-poster:hover {
            flex: 1.4;
            filter: brightness(1.15);
        }

        /* 4 Distinct Stylistic Retro Background Themes */
        .theme-0 {
            background-color: #1a102f;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23a855f7' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='2' y='6' width='20' height='12' rx='3'/%3E%3Cpath d='M6 12h4M8 10v4'/%3E%3Ccircle cx='15' cy='11' r='1' fill='%23a855f7'/%3E%3Ccircle cx='18' cy='13' r='1' fill='%23a855f7'/%3E%3C/svg%3E");
            border-top: 3px solid #a855f7;
        }

        .theme-1 {
            background-color: #0f1d2e;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2338bdf8' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 11h4M8 9v4'/%3E%3Ccircle cx='15' cy='12' r='1.5' fill='%2338bdf8'/%3E%3Ccircle cx='18' cy='10' r='1.5' fill='%2338bdf8'/%3E%3Cpath d='M2 9.5C2 7 4 6 7 6h10c3 0 5 1 5 3.5v5c0 3-2 4.5-4 4.5l-2.5-2h-7L6 19c-2 0-4-1.5-4-4.5v-5z'/%3E%3C/svg%3E");
            border-top: 3px solid #38bdf8;
        }

        .theme-2 {
            background-color: #2a0f1d;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ff0055' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='4' y='4' width='16' height='16' rx='2'/%3E%3Cpath d='M8 12h4M10 10v4'/%3E%3Ccircle cx='15' cy='10' r='1' fill='%23ff0055'/%3E%3Ccircle cx='15' cy='14' r='1' fill='%23ff0055'/%3E%3C/svg%3E");
            border-top: 3px solid #ff0055;
        }

        .theme-3 {
            background-color: #0d2818;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2300e676' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 12h4M8 10v4'/%3E%3Ccircle cx='14' cy='13' r='1' fill='%2300e676'/%3E%3Ccircle cx='17' cy='10' r='1' fill='%2300e676'/%3E%3Cpath d='M6 6h12a4 4 0 0 1 4 4v5a3 3 0 0 1-3 3l-3-2H8l-3 2a3 3 0 0 1-3-3v-5a4 4 0 0 1 4-4z'/%3E%3C/svg%3E");
            border-top: 3px solid #00e676;
        }

        /* Front game title overlay styling */
        .poster-title-overlay {
            background: rgba(10, 13, 18, 0.85);
            backdrop-filter: blur(2px);
            width: 100%;
            padding: 4px 2px;
            border-radius: 4px;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            color: #ffffff;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.9);
            word-break: break-word;
            line-height: 1.2;
        }

        .poster-placeholder {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667788;
            font-size: 12px;
            background: #121820;
        }

        .collection-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .collection-title {
            font-weight: bold;
            font-size: 16px;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 190px;
        }

        .collection-subtitle {
            font-size: 12px;
            color: #8899a6;
            margin-top: 2px;
        }

        .btn-delete {
            background: transparent;
            border: none;
            color: #ff4d4d;
            font-size: 16px;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 4px;
            transition: background 0.2s;
        }
        .btn-delete:hover {
            background: rgba(255, 77, 77, 0.2);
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

    <div class="overlay-container">
        <div class="container">
            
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

          
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="font-weight: bold; color: #ffffff; margin: 0;">My Collections</h2>
                <div style="display: flex; gap: 10px;">
                    <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#createForm" style="font-weight: bold;">
                        + New Collection
                    </button>
                    <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#addGameForm" style="font-weight: bold; background-color: #00b0ff; border: none;">
                        + Add Game to Collection
                    </button>
                </div>
            </div>

          
            <div class="collapse" id="createForm">
                <div class="action-card">
                    <h4 style="color: #fff; font-weight: bold; margin-bottom: 15px;">Create New Collection</h4>
                    <form method="POST" action="collections.php" style="display: flex; gap: 10px;">
                        <input type="hidden" name="action" value="create_collection">
                        <input type="text" name="collection_name" class="form-control" placeholder="e.g. Masterpieces, Favorites..." required>
                        <button type="submit" class="btn btn-success" style="font-weight: bold; min-width: 120px;">Save</button>
                    </form>
                </div>
            </div>

            <div class="collapse" id="addGameForm">
                <div class="action-card">
                    <h4 style="color: #fff; font-weight: bold; margin-bottom: 15px;">Add Game to Collection</h4>
                    <form method="POST" action="collections.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <input type="hidden" name="action" value="add_game">
                        <select name="collection_id" class="form-control" style="flex: 1;" required>
                            <option value="">-- Select Collection --</option>
                            <?php 
                            mysqli_data_seek($collections_result, 0);
                            while ($col = mysqli_fetch_assoc($collections_result)): 
                            ?>
                                <option value="<?php echo $col['collection_id']; ?>"><?php echo htmlspecialchars($col['collection_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                        <select name="game_id" class="form-control" style="flex: 1;" required>
                            <option value="">-- Select Game --</option>
                            <?php foreach ($games_list as $g): ?>
                                <option value="<?php echo $g['game_id']; ?>"><?php echo htmlspecialchars($g['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-success" style="font-weight: bold; min-width: 120px;">Add</button>
                    </form>
                </div>
            </div>

   
            <div class="collection-grid">
                <?php 
                mysqli_data_seek($collections_result, 0);
                if (mysqli_num_rows($collections_result) > 0): 
                    while ($col = mysqli_fetch_assoc($collections_result)): 
                        $c_id = $col['collection_id'];
                        
                       
                        $titles_query = "
                            SELECT g.game_id, g.title 
                            FROM collection_games cg
                            JOIN games g ON cg.game_id = g.game_id
                            WHERE cg.collection_id = '$c_id'
                            LIMIT 4
                        ";
                        $titles_res = mysqli_query($conn, $titles_query);
                ?>
                    <div class="collection-card">
                    
                        <div class="poster-stack">
                            <?php 
                            if (mysqli_num_rows($titles_res) > 0):
                                $theme_index = 0;
                                while ($t_row = mysqli_fetch_assoc($titles_res)):
                                    $current_theme = "theme-" . ($theme_index % 4);
                                    $theme_index++;
                            ?>
                                    <div class="retro-poster <?php echo $current_theme; ?>">
                                        <div class="poster-title-overlay">
                                            <?php echo htmlspecialchars($t_row['title']); ?>
                                        </div>
                                    </div>
                            <?php 
                                endwhile; 
                            else:
                            ?>
                                <div class="poster-placeholder">Empty Collection</div>
                            <?php endif; ?>
                        </div>

                     
                        <div class="collection-info">
                            <div>
                                <div class="collection-title"><?php echo htmlspecialchars($col['collection_name']); ?></div>
                                <div class="collection-subtitle"><?php echo (int)$col['game_count']; ?> Games</div>
                            </div>
                            <form method="POST" action="collections.php" onsubmit="return confirm('Are you sure you want to delete this collection?');">
                                <input type="hidden" name="action" value="delete_collection">
                                <input type="hidden" name="collection_id" value="<?php echo $c_id; ?>">
                                <button type="submit" class="btn-delete" title="Delete Collection">🗑️</button>
                            </form>
                        </div>
                    </div>
                <?php 
                    endwhile; 
                else: 
                ?>
                    <div style="grid-column: 1 / -1; text-align: center; color: #8899a6; padding: 40px;">
                        No collections created yet. Click <strong>+ New Collection</strong> to start!
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

  
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>