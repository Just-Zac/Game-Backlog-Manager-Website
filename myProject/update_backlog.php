<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if(isset($_SESSION['user_id'], $_POST['game_id'])){
    $uid = (int)$_SESSION['user_id'];
    $gid = (int)$_POST['game_id'];
    $status = $_POST['status'];
    $priority = $_POST['priority'];
    $ownership = $_POST['ownership'];
    $hours = (int)$_POST['hours'];
    
   
    $sql = "INSERT INTO user_game_progress (user_id, game_id, status, ownership_status, priority, hours_played)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                status = VALUES(status), 
                ownership_status = VALUES(ownership_status), 
                priority = VALUES(priority), 
                hours_played = VALUES(hours_played)";
            
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "iisssi", $uid, $gid, $status, $ownership, $priority, $hours);
    
    if (mysqli_stmt_execute($stmt)) {

        $game_title = "a game";
        $stmt_title = mysqli_prepare($conn, "SELECT title FROM games WHERE game_id = ?");
        mysqli_stmt_bind_param($stmt_title, "i", $gid);
        mysqli_stmt_execute($stmt_title);
        $res_title = mysqli_stmt_get_result($stmt_title);
        if ($title_row = mysqli_fetch_assoc($res_title)) {
            $game_title = $title_row['title'];
        }

     
        logActivity($conn, $uid, 'status_update', "Marked <strong>" . htmlspecialchars($game_title) . "</strong> as <em>" . htmlspecialchars($status) . "</em>.");

   
        if ($status === 'Completed' || $status === 'Finished') {
            $ach_query = mysqli_query($conn, "SELECT achievement_id, achievement_name FROM achievements WHERE game_id = '$gid' AND (achievement_name LIKE '%Completed%' OR achievement_name LIKE '%Finished%' OR achievement_name LIKE '%Defeat%' OR achievement_name LIKE '%Beat%' OR achievement_name LIKE '%Save%' OR achievement_name LIKE '%Hero%') LIMIT 1");
            if ($ach = mysqli_fetch_assoc($ach_query)) {
                $aid = $ach['achievement_id'];
                $ach_name = $ach['achievement_name'];
                
                $unlocked = mysqli_query($conn, "INSERT IGNORE INTO user_achievements (user_id, achievement_id) VALUES ('$uid', '$aid')");
                if ($unlocked && mysqli_affected_rows($conn) > 0) {
                    logActivity($conn, $uid, 'achievement', "Unlocked achievement 🏆 <strong>" . htmlspecialchars($ach_name) . "</strong> in " . htmlspecialchars($game_title) . "!");
                }
            }
        }

       
        if ($hours >= 10) {
            $ach_query2 = mysqli_query($conn, "SELECT achievement_id, achievement_name FROM achievements WHERE game_id = '$gid' AND (achievement_name LIKE '%10%' OR achievement_name LIKE '%Veteran%' OR achievement_name LIKE '%Played%') LIMIT 1");
            if ($ach2 = mysqli_fetch_assoc($ach_query2)) {
                $aid2 = $ach2['achievement_id'];
                $ach2_name = $ach2['achievement_name'];

                $unlocked2 = mysqli_query($conn, "INSERT IGNORE INTO user_achievements (user_id, achievement_id) VALUES ('$uid', '$aid2')");
                if ($unlocked2 && mysqli_affected_rows($conn) > 0) {
                    logActivity($conn, $uid, 'achievement', "Unlocked achievement 🏆 <strong>" . htmlspecialchars($ach2_name) . "</strong> in " . htmlspecialchars($game_title) . "!");
                }
            }
        }
    }
    
    header("Location: my_backlog.php");
    exit();
}
?>