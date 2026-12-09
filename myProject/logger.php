<?php
require_once('DBConnect.php');

function logActivity($conn, $user_id, $activity_type, $description) {
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $activity_type = mysqli_real_escape_string($conn, $activity_type);
    $description = mysqli_real_escape_string($conn, $description);

    $sql = "INSERT INTO activity_log (user_id, activity_type, description) 
            VALUES ('$user_id', '$activity_type', '$description')";
    
    return mysqli_query($conn, $sql);
}
?>