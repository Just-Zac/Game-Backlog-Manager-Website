<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if (isset($_SESSION['user_id'], $_POST['game_id'], $_POST['score'], $_POST['review_text'])) {
    $uid = (int)$_SESSION['user_id'];
    $gid = (int)$_POST['game_id'];
    
  
    $score = isset($_POST['score']) ? (int)$_POST['score'] : 0;
    $score = max(1, min(10, $score));

    $review = trim($_POST['review_text']);

  
    $sql = "INSERT INTO reviews (user_id, game_id, score, review_text) 
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE score = VALUES(score), review_text = VALUES(review_text)";
            
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiis", $uid, $gid, $score, $review);
    
    if (mysqli_stmt_execute($stmt)) {
  
        $game_query = mysqli_query($conn, "SELECT title FROM games WHERE game_id = '$gid'");
        if ($game_row = mysqli_fetch_assoc($game_query)) {
            $game_title = $game_row['title'];
            
       
            logActivity($conn, $uid, 'review', "Reviewed <strong>" . htmlspecialchars($game_title) . "</strong> with rating $score/10.");
        }
    }

    header("Location: reviews.php");
    exit();
}
?>