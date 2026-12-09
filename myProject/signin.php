<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once('DBConnect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['uname']);
    $password = trim($_POST['pass']);

    if (empty($username) || empty($password)) {
        die("Please fill in both username and password fields.");
    }


    $stmt = mysqli_prepare($conn, "SELECT user_id, username, password, role FROM user WHERE username = ? LIMIT 1");
    
    if (!$stmt) {
        die("Database query error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $row['password']) || $password === $row['password']) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'] ?? 'user';

     
            header("Location: home.php");
            exit();
        } else {
            die("<div style='color: white; background: #222; padding: 20px; font-family: sans-serif; text-align: center;'>Invalid Password. <a href='index.php' style='color: #90ee90;'>Try again</a></div>");
        }
    } else {
        die("<div style='color: white; background: #222; padding: 20px; font-family: sans-serif; text-align: center;'>User not found. <a href='index.php' style='color: #90ee90;'>Try again</a></div>");
    }
} else {
    header("Location: index.php");
    exit();
}
?>