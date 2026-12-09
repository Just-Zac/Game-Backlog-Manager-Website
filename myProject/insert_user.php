<?php
require_once('DBConnect.php');

if(isset($_POST['uname']) && isset($_POST['eml']) && isset($_POST['psw']) && isset($_POST['rol'])){
	$p = $_POST['uname'];
	$c = $_POST['eml'];
	$w = $_POST['psw'];
	$r = $_POST['rol'];
	
	// Enforce admin password restriction
	if ($r === 'admin' && $w !== 'admin123') {
		header("Location: signup.php?error=invalid_admin_password");
		exit();
	}
	
	$stmt = mysqli_prepare($conn, "INSERT INTO user (username, email, password, role) VALUES (?, ?, ?, ?)");
	mysqli_stmt_bind_param($stmt, "ssss", $p, $c, $w, $r);
	
	if(mysqli_stmt_execute($stmt)){
		header("Location: show_users.php");
		exit();
	} else {
		header("Location: signup.php");
		exit();
	}
}
?>