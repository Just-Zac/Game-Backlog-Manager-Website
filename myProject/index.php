<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once('DBConnect.php');


if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="utf-8"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <title> Sign In </title>
      <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
      <link href="css/bootstrap.min.css" rel="stylesheet"/>
      <link href="css/font-awesome.min.css" rel="stylesheet"/>
      <link href="css/animate.min.css" rel="stylesheet"/>
      <link href="css/main.css" rel="stylesheet"/> 
      <style>
          body, input, select, textarea, button, table, div, p, span, a {
              font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif !important;
          }
          #header, #header * {
              font-family: 'Press Start 2P', monospace !important;
          }
      </style>
  </head>
  <body>
	<section id="header" style="background-color: #000000; padding: 15px 30px; font-family: 'Press Start 2P', monospace; border-bottom: 2px solid #ff0000;">
		<div class="row" style="display: flex; align-items: center;">  
			<div class="col-md-4" style="font-size: 20px; color: #ff0000; font-weight: bold; text-shadow: 2px 2px #550000;"> 
				Game Backlogged 
			</div>
			<div class="col-md-8" style="text-align: right;"> 
				<a href="index.php" style="color: #ff0000; font-size: 11px; text-decoration: none; margin-left: 15px; text-transform: uppercase;"> Home </a> 
				<a href="signup.php" style="color: #ff0000; font-size: 11px; text-decoration: none; margin-left: 15px; text-transform: uppercase;"> Register </a> 
			</div>
		</div>
	</section>
	<section id="section1" style="display: flex; justify-content: center; align-items: center; min-height: 80vh; padding: 20px 0;">
		
		<div style="background: rgba(0, 0, 0, 0.75); padding: 35px 30px; border-radius: 20px; box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.7); border: 1px solid rgba(255, 255, 255, 0.1); width: 100%; max-width: 420px; text-align: center; box-sizing: border-box;">
        
		
			<div style="color: #90ee90; font-size: 20px; font-weight: bold; margin-bottom: 6px;">
				Welcome to Game_Backlogged
			</div>
			<div style="color: #90ee90; font-size: 14px; margin-bottom: 20px; opacity: 0.9;">
				Keep Track of your games
			</div>
			<div style="margin-top: 0; margin-bottom: 25px; font-size: 26px; font-weight: bold; color: #ffffff;">
				SIGN IN
			</div>

		
			<form action="signin.php" method="post" style="width: 100% !important; margin: 0 !important; padding: 0 !important; text-align: left; color: #fff; box-sizing: border-box;">
				<div style="margin-bottom: 18px; width: 100%;">
					<label style="font-weight: bold; margin-bottom: 6px; display: block; font-size: 14px;">Username:</label>
					<input type="text" name="uname" style="width: 100% !important; padding: 12px 16px; border-radius: 12px; border: 1px solid #444; background: rgba(255, 255, 255, 0.95); color: #000; box-sizing: border-box !important; outline: none; margin: 0 !important;" required>
				</div>

				<div style="margin-bottom: 25px; width: 100%;">
					<label style="font-weight: bold; margin-bottom: 6px; display: block; font-size: 14px;">Password:</label>
					<input type="password" name="pass" style="width: 100% !important; padding: 12px 16px; border-radius: 12px; border: 1px solid #444; background: rgba(255, 255, 255, 0.95); color: #000; box-sizing: border-box !important; outline: none; margin: 0 !important;" required>
				</div>

	
				<button type="submit" style="width: 100% !important; background-color: #4CAF50 !important; color: white !important; padding: 12px 0 !important; border: none !important; border-radius: 25px !important; cursor: pointer; font-size: 16px; font-weight: bold; display: block !important; box-sizing: border-box !important; margin: 0 !important; float: none !important;">
					Sign In
				</button>
			</form>

		
			<div style="margin-top: 25px; color: #ddd; font-size: 14px; text-align: center;">
				Don't have an account? <a href="signup.php" style="color: #90ee90; font-weight: bold; text-decoration: underline;">Sign Up here.</a>
			</div>
		</div>
	</section>
	
	<section id="footer"></section>
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
  </body> 
</html>