<?php
session_start();
require_once('DBConnect.php');
require_once('logger.php');

if(isset($_SESSION['user_id'], $_POST['collection_name'])){
	$uid = $_SESSION['user_id'];
	$cname = trim($_POST['collection_name']);
	
	$stmt = mysqli_prepare($conn, "INSERT INTO collections (user_id, collection_name) VALUES (?, ?)");
	mysqli_stmt_bind_param($stmt, "is", $uid, $cname);
	
	if (mysqli_stmt_execute($stmt)) {
		
		logActivity($conn, $uid, 'collection', "Created a new collection: 📁 <strong>" . htmlspecialchars($cname) . "</strong>.");
	}
	
	header("Location: collections.php");
	exit();
}
?>