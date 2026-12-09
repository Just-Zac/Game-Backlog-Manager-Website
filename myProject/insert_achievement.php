<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit();
}

if (isset($_POST['game_id'], $_POST['achievement_name'])) {
    $uid = $_SESSION['user_id'];
    $gid = $_POST['game_id'];
    $aname = trim($_POST['achievement_name']);

    $stmt = mysqli_prepare($conn, "INSERT INTO achievements (game_id, achievement_name) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "is", $gid, $aname);
    
    if (mysqli_stmt_execute($stmt)) {
      
        $game_title = "a game";
        $title_query = mysqli_query($conn, "SELECT title FROM games WHERE game_id = '$gid'");
        if ($title_row = mysqli_fetch_assoc($title_query)) {
            $game_title = $title_row['title'];
        }

     
        logActivity($conn, $uid, 'achievement', "Created new achievement 🏆 <strong>" . htmlspecialchars($aname) . "</strong> for <strong>" . htmlspecialchars($game_title) . "</strong>.");

        header("Location: achievements.php");
        exit();
    } else {
        header("Location: add_achievement.php");
        exit();
    }
}
?>