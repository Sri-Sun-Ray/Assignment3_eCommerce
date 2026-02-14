<?php // <--- do NOT put anything before this PHP tag

include('functions.php');

// get the cookieMessage, this must be done before any HTML is sent to the browser.
$cookieMessage = getCookieMessage();

?>
<!doctype html>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8" /> 
	<title>Khalid's Electronics - Shopping Cart</title>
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
			if($cookieMessage != "") {
				echo "<div class='cookie-message'>$cookieMessage</div>";
			}
		?>
		
		<h2>Your Shopping Cart</h2>

		<?php
		// does the user have items in the shopping cart?
		if(isset($_COOKIE['ShoppingCart']) && $_COOKIE['ShoppingCart'] != '')
		{
			// the shopping cart cookie contains a list of productIDs separated by commas
			// we need to split this string into an array by exploding it.
			$productID_list = explode(",", $_COOKIE['ShoppingCart']);
			
			// remove any duplicate items from the cart. although this should never happen we 
			// must make absolutely sure because if we don't we might get a primary key violation.
			$productID_list = array_unique($productID_list);
			
			$dbh = connectToDatabase();

			// create a SQL statement to select the product and brand info about a given ProductID
			$statement = $dbh->prepare('
				SELECT * 
				FROM Products 
				INNER JOIN Brands ON Products.BrandID = Brands.BrandID
				WHERE ProductID = ? 
			');

			$totalPrice = 0;
			
			echo "<div class='cart-items' style='display: grid; gap: 1rem; margin-bottom: 2rem;'>";
			
			// loop over the productIDs that were in the shopping cart.
			foreach($productID_list as $productID)
			{
				// great thing about prepared statements is that we can use them multiple times.
				// bind the first question mark to the productID in the shopping cart.
				$statement->bindValue(1,$productID);
				$statement->execute();
				
				// did we find a match?
				if($row = $statement->fetch(PDO::FETCH_ASSOC))
				{				
					$ProductID = makeOutputSafe($row['ProductID']); 
					$Description = makeOutputSafe($row['Description']); 
					$Price = makeOutputSafe($row['Price']); 
					$BrandName = makeOutputSafe($row['BrandName']); 
					
					// add the price of this item to the $totalPrice
					$totalPrice += $row['Price'];
					
					echo "<div style='background: var(--white); padding: 1.5rem; border-radius: 8px; box-shadow: var(--card-shadow); display: flex; align-items: center; gap: 1.5rem;'>";
					// Product Image
					echo "<img src='./assets/ProductPictures/$ProductID.jpg' alt='Product Image' style='width: 100px; border-radius: 4px; border: 1px solid #ddd;'>";
					
					// Product Details
					echo "<div style='flex: 1;'>";
					echo "<h3>$Description</h3>";
					echo "<p><strong>Brand:</strong> $BrandName</p>";
					echo "</div>";
					
					// Price
					echo "<div>";
					echo "<p style='font-size: 1.25rem; font-weight: bold; color: var(--secondary-color);'>$$Price</p>";
					echo "</div>";
					
					echo "</div>";
				}
			}
			echo "</div>";

			// Output the Total Price
			echo "<div style='text-align: right; margin-bottom: 2rem;'>";
			echo "<h2>Total Price: <span style='color: var(--primary-color);'>$$totalPrice</span></h2>";
			echo "</div>";
			
			// you are allowed to stop and start the PHP tags so you don't need to use lots of echo statements.
			?>
			
			<div style="background: var(--white); padding: 2rem; border-radius: 8px; box-shadow: var(--card-shadow); max-width: 600px; margin: 0 auto;">
				<h3 style="margin-bottom: 1.5rem; text-align: center;">Ready to Checkout?</h3>
				
				<form action='ProcessOrder.php' method='POST' style="display: flex; flex-direction: column; gap: 1rem;">
				
					<div>
						<label for="UserName">Enter your Username to confirm order:</label>
						<input type="text" name="UserName" id="UserName" placeholder="Username" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
					</div>
				
					<button type="submit" name="BuyButton" style="background-color: var(--primary-color); color: white; padding: 1rem; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 1.1rem;">Confirm Order</button>
					 
				</form>
				
				<form action='EmptyCart.php' method='POST' style="margin-top: 1rem;">
					<input type='submit' name='EmptyCart' value='Empty Shopping Cart' id='EmptyCart' style="background-color: #EF4444; color: white; padding: 0.75rem; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-weight: 600;" />
				</form>
			</div>
			<?php 		
		}
		else
		{
			echo "<div style='text-align: center; padding: 3rem; background: var(--white); border-radius: 8px; box-shadow: var(--card-shadow);'>";
			echo "<h3 style='margin-bottom: 1rem;'>Your Cart is Empty!</h3>";
			echo "<p>Looks like you haven't added anything to your cart yet.</p>";
			echo "<a href='Homepage.php' style='display: inline-block; margin-top: 1.5rem; background: var(--primary-color); color: white; padding: 0.75rem 1.5rem; border-radius: 4px; text-decoration: none; font-weight: 600;'>Start Shopping</a>";
			echo "</div>";
		}
		?>
	</div>
	
	<footer>
		<p>&copy; <?php echo date("Y"); ?> Khalid's Electronics. All rights reserved.</p>
	</footer>
</body>
</html>
