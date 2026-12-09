<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['collection_id'], $_POST['game_id'])) {
    $cid = intval($_POST['collection_id']);
    $gid = intval($_POST['game_id']);
    $user_id = $_SESSION['user_id'];
    
    $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO collection_games (collection_id, game_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $cid, $gid);
    
    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
     
        $details_query = "
            SELECT c.name AS collection_name, g.title AS game_title 
            FROM collections c, games g 
            WHERE c.collection_id = ? AND g.game_id = ?
        ";
        $d_stmt = mysqli_prepare($conn, $details_query);
        mysqli_stmt_bind_param($d_stmt, "ii", $cid, $gid);
        mysqli_stmt_execute($d_stmt);
        $res = mysqli_stmt_get_result($d_stmt);
        
        if ($row = mysqli_fetch_assoc($res)) {
            $log_details = "Added " . $row['game_title'] . " to collection '" . $row['collection_name'] . "'.";
        } else {
            $log_details = "Added game ID {$gid} to collection ID {$cid}.";
        }

        logActivity($conn, $user_id, 'add_to_collection', $log_details);
    }
    
    header("Location: collections.php");
    exit();
}
?>