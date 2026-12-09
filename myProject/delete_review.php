<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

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
if (!$is_admin) {
    header("Location: reviews.php");
    exit();
}

if (isset($_GET['review_id'])) {
    $review_id = (int)$_GET['review_id'];

    $info_stmt = mysqli_prepare($conn, "SELECT r.review_text, g.title FROM reviews r JOIN games g ON r.game_id = g.game_id WHERE r.review_id = ?");
    mysqli_stmt_bind_param($info_stmt, "i", $review_id);
    mysqli_stmt_execute($info_stmt);
    $info_res = mysqli_stmt_get_result($info_stmt);
    $review_info = mysqli_fetch_assoc($info_res);


    $del_stmt = mysqli_prepare($conn, "DELETE FROM reviews WHERE review_id = ?");
    mysqli_stmt_bind_param($del_stmt, "i", $review_id);
    
    if (mysqli_stmt_execute($del_stmt) && $review_info) {
        logActivity($conn, $user_id, 'review_delete', "Admin deleted review for <strong>" . htmlspecialchars($review_info['title']) . "</strong>.");
    }
}

header("Location: reviews.php");
exit();
?>