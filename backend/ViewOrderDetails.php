<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8" /> 
	<title>Khalid's Electronics - Order Details</title>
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
		include('functions.php');
		$cookieMessage = getCookieMessage();
		if($cookieMessage != "") {
			echo "<div class='cookie-message'>$cookieMessage</div>";
		}
		
		// did the user provided an OrderID via the URL?
		if(isset($_GET['OrderID']))
		{
			$UnsafeOrderID = $_GET['OrderID'];
			$dbh = connectToDatabase();
			
			// select the order details and customer details. (you need to use an INNER JOIN)
			// but only show the row WHERE the OrderID is equal to $UnsafeOrderID.
			$statement = $dbh->prepare('
				SELECT * 
				FROM Orders 
				INNER JOIN Customers ON Customers.CustomerID = Orders.CustomerID 
				WHERE OrderID = ? ; 
			');
			$statement->bindValue(1,$UnsafeOrderID);
			$statement->execute();
			
			// did we get any results?
			if($row1 = $statement->fetch(PDO::FETCH_ASSOC))
			{
				// Output the Order Details.
				$FirstName = makeOutputSafe($row1['FirstName']); 
				$LastName = makeOutputSafe($row1['LastName']); 
				$OrderID = makeOutputSafe($row1['OrderID']); 
				$UserName = makeOutputSafe($row1['UserName']); 
				$Address = makeOutputSafe($row1['Address']); 
				$City = makeOutputSafe($row1['City']); 
				$TimeStamp = $row1['TimeStamp']; // TimeStamp is an integer, safe to use directly but good practice to check format.
				$DateDate = date("F j, Y, g:i a", $TimeStamp);

				// display the OrderID
				echo "<h2>Order Details for Order #$OrderID</h2>";
				
				echo "<div style='background: var(--white); padding: 1.5rem; border-radius: 8px; box-shadow: var(--card-shadow); margin-bottom: 2rem;'>";
				echo "<h3 style='border-bottom: 1px solid #eee; padding-bottom: 0.5rem; margin-bottom: 1rem;'>Customer Information</h3>";
				echo "<table style='width: 100%;'>";
				echo "<tr><th style='text-align: left; padding: 0.5rem;'>UserName:</th><td>$UserName</td></tr>";
				echo "<tr><th style='text-align: left; padding: 0.5rem;'>Customer Name:</th><td>$FirstName $LastName </td></tr>";
				echo "<tr><th style='text-align: left; padding: 0.5rem;'>Address:</th><td>$Address</td></tr>";
				echo "<tr><th style='text-align: left; padding: 0.5rem;'>City:</th><td>$City</td></tr>";
				echo "<tr><th style='text-align: left; padding: 0.5rem;'>Date:</th><td>$DateDate</td></tr>";
				echo "</table>";
				echo "</div>";
				
				// select all the products that are in this order (you need to use INNER JOIN)
				// this will involve three tables: OrderProducts, Products and Brands.
				$statement2 = $dbh->prepare('
					SELECT * 
					FROM OrderProducts
					INNER JOIN Products ON OrderProducts.ProductID = Products.ProductID
					INNER JOIN Brands ON Products.BrandID = Brands.BrandID
					WHERE OrderID = ? ; 
				');
				$statement2->bindValue(1,$UnsafeOrderID);
				$statement2->execute();
				
				$totalPrice = 0;
				echo "<h3>Products in this Order:</h3>";
				echo "<div class='order-products' style='display: grid; gap: 1rem;'>";
				
				// loop over the products in this order. 
				while($row2 = $statement2->fetch(PDO::FETCH_ASSOC))
				{
					//NOTE: pay close attention to the variable names.
					$ProductID = makeOutputSafe($row2['ProductID']); 
					$Description = makeOutputSafe($row2['Description']); 
					$BrandName = makeOutputSafe($row2['BrandName']); 
					$Price = makeOutputSafe($row2['Price']); 
					
					// add the price to the $totalPrice variable.
					$totalPrice += $row2['Price'];
					
					echo "<div style='background: var(--white); padding: 1.5rem; border-radius: 8px; box-shadow: var(--card-shadow); display: flex; align-items: center; gap: 1.5rem;'>";
					
					// Product Image
					echo "<a href='ViewProduct.php?ProductID=$ProductID'>";
					echo "<img src='./assets/ProductPictures/$ProductID.jpg' alt='Product Image' style='width: 80px; border-radius: 4px; border: 1px solid #ddd;'>";
					echo "</a>";
					
					// Product Details
					echo "<div style='flex: 1;'>";
					echo "<h4>$Description</h4>";
					echo "<p><strong>Brand:</strong> $BrandName</p>";
					echo "</div>";
					
					// Price
					echo "<div>";
					echo "<p style='font-size: 1.1rem; font-weight: bold; color: var(--secondary-color);'>$$Price</p>";
					echo "</div>";
					
					echo "</div>";
				}		
				echo "</div>";
				
				// display the $totalPrice .
				echo "<div style='text-align: right; margin-top: 2rem;'>";
				echo "<h2>Total Order Value: <span style='color: var(--primary-color);'>$$totalPrice</span></h2>";
				echo "</div>";
			}
			else 
			{
				echo "System Error: OrderID not found";
			}
		}
		else
		{
			echo "System Error: OrderID was not provided";
		}
		?>
	</div>
	
	<footer>
		<p>&copy; <?php echo date("Y"); ?> Khalid's Electronics. All rights reserved.</p>
	</footer>
</body>
</html>
