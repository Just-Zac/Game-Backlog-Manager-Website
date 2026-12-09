<html lang="en">
  <head>
      <meta charset="utf-8"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <meta name="description" content="About the site"/>
      <meta name="author" content="Author name"/>
      <title> Sign Up </title>
    
 
      <link href="css/bootstrap.min.css" rel="stylesheet"/>
	  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
      <link href="css/font-awesome.min.css" rel="stylesheet"/>
      <link href="css/animate.min.css" rel="stylesheet"/>
      <link href="css/main.css" rel="stylesheet"/> 
  </head>
  
  <body>
	<section id="header" style="background-color: #000000; padding: 15px 30px; font-family: 'Press Start 2P', monospace; border-bottom: 2px solid #ff0000;">
		<div class="row" style="display: flex; align-items: center;">  
			<div class="col-md-4" style="font-size: 20px; color: #ff0000; font-weight: bold; text-shadow: 2px 2px #550000;"> 
				Game Backlogged 
			</div>
			<div class="col-md-8" style="text-align: right;"> 
				<a href="index.php" style="color: #ff0000; font-size: 11px; text-decoration: none; margin-left: 15px; text-transform: uppercase;"> Home </a> 
			</div>
		</div>
	</section>
	
	<section id="section1">
		<div class="title"> SIGN UP </div>
		<?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_admin_password'): ?>
			<p style="color: #ff4d4d; text-align: center; font-weight: bold;">
				Admin registration requires the correct admin key password!
			</p>
		<?php endif; ?>
		
		<form action="insert_user.php" class="form_design" method="post" style="color: #ffffff; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.9); font-weight: bold;">
			<label>User Name:</label> 
			<input type="text" name="uname" required> <br/> 
			
			<label>Email:</label> 
			<input type="text" name="eml" required> <br/>
			
			<label>Password:</label> 
			<input type="password" name="psw" required> <br/>
			
			<label>Role:</label> 
			<select name="rol" style="width: 100%; padding: 12px 20px; margin: 8px 0; border-radius: 15px; color: #000;">
				<option value="general">General</option>
				<option value="admin">Admin</option>
			</select> 
			<br/> <br/>
			<input type="submit" value="Sign Up">
		</form>
	</section>
  

	<section id="footer"> 
	
	</section>
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.isotope.min.js"></script>
    <script src="js/wow.min.js"></script>
  </body> 
</html>