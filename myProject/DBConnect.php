<?php
$servername = "localhost";
$username = "root";
$password="";
$dbname = "game_backlog";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn -> connect_error)
{
		die("Connection failed: " . $conn->connect_error);
}
?>