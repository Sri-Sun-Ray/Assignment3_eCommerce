<?php // <--- do NOT put anything before this PHP tag
	include('functions.php');
	$cookieMessage = getCookieMessage();
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8" /> 
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Sign Up Page - Khalid's Electronics</title>
	<link rel="stylesheet" type="text/css" href="shopstyle.css" />
</head>
<body>
	<header>
		<h1>Khalid's Electronics</h1>
		<nav style="margin-top: 1rem;">
			<a href="Homepage.php" style="font-weight: 600; color: var(--primary-color);">Home</a> | 
			<a href="CustomerList.php" style="font-weight: 600; color: var(--primary-color);">Customers</a> |
			<a href="OrderList.php" style="font-weight: 600; color: var(--primary-color);">Orders</a> |
			<a href="ViewCart.php" style="font-weight: 600; color: var(--primary-color);">View Cart 🛒</a>
		</nav>
	</header>
	
	<div class="container">
		<?php
			// display any error messages.
			if ($cookieMessage && $cookieMessage != "") {
				echo "<div class='cookie-message'>$cookieMessage</div>";
			}
		?>
		
		<form action="AddNewCustomer.php" method="POST">
			<fieldset>
				<legend style="display:none;">User Details</legend>
				
				<div>
					<label for="UserName">Username</label>
					<input type="text" id="UserName" name="UserName" placeholder="Choose a username" required>
				</div>
				
				<div>
					<label for="FirstName">First Name</label>
					<input type="text" id="FirstName" name="FirstName" placeholder="Enter your first name" required>
				</div>
				
				<div>
					<label for="LastName">Last Name</label>
					<input type="text" id="LastName" name="LastName" placeholder="Enter your last name" required>
				</div>
				
				<div>
					<label for="Address">Address</label>
					<input type="text" id="Address" name="Address" placeholder="Enter your street address" required>
				</div>
				
				<div>
					<label for="City">City</label>
					<input type="text" id="City" name="City" placeholder="Enter your city" required>
				</div>
				
				<button type="submit">Complete Sign Up</button>
			</fieldset>
		</form>
	</div>
	
	<footer>
		<p>&copy; <?php echo date("Y"); ?> Khalid's Electronics. All rights reserved.</p>
	</footer>
	
</body>
</html>