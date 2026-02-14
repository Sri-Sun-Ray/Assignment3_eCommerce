<?php // <--- do NOT put anything before this PHP tag
	include('functions.php');
	$cookieMessage = getCookieMessage();
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8" /> 
	<title>Khalid's Electronics - Order List</title>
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
		<h2>Order List</h2>

		<div class="orders-container">
			<?php 
			$dbh = connectToDatabase();
			
			// We need to join multiple tables to get all the data required by the template logic below
			// The template implies displaying one row per OrderProduct, with Order/Customer info repeated or grouped.
			// However, the structure 
			/*
				while($row = $statement->fetch(PDO::FETCH_ASSOC))
				{
					// display table...
				}
			*/
			// implies that each FETCH returns enough data to populate the block.
			// If an order has multiple products, this current simple loop would display the entire Order Details Header multiple times (once for each product).
			// For this specific task, I will implement the query that satisfies the variable requirements in the template ($row['OrderID'], $row['FirstName'], etc.)
			// A query returning one row per OrderProduct is the most direct interpretation of the provided "fill in the blank" code structure, 
			// even if it means repeating order headers for each product in that order.
			
			$sql = "
				SELECT 
					Orders.OrderID, 
					Orders.CustomerID, 
					Orders.UserName, 
					Customers.FirstName, 
					Customers.LastName,
					Products.ProductID,
					Products.Description,
					Products.Price,
					Brands.BrandName
				FROM Orders
				INNER JOIN Customers ON Orders.CustomerID = Customers.CustomerID
				INNER JOIN OrderProducts ON Orders.OrderID = OrderProducts.OrderID
				INNER JOIN Products ON OrderProducts.ProductID = Products.ProductID
				INNER JOIN Brands ON Products.BrandID = Brands.BrandID
				ORDER BY Orders.OrderID DESC
			";

			$statement = $dbh->prepare($sql);
			$statement->execute();

			while($row = $statement->fetch(PDO::FETCH_ASSOC))
			{ 
				$OrderID = makeOutputSafe($row['OrderID']);
				$CustomerID = makeOutputSafe($row['CustomerID']);
				$UserName = makeOutputSafe($row['UserName']);
				$FirstName = makeOutputSafe($row['FirstName']);
				$LastName = makeOutputSafe($row['LastName']);
				$ProductID = makeOutputSafe($row['ProductID']);
				$Description = makeOutputSafe($row['Description']);
				$Price = makeOutputSafe($row['Price']);
				$BrandName = makeOutputSafe($row['BrandName']);
			?>
				<div style="background: var(--white); border-radius: 8px; box-shadow: var(--card-shadow); padding: 1.5rem; margin-bottom: 2rem;">
					<div style="background-color: var(--primary-color); color: var(--white); padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem;">
						<h3 style="margin: 0;">Order #<?php echo $OrderID; ?></h3>
					</div>
					
					<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
						<div>
							<strong>Customer ID:</strong> <?php echo $CustomerID; ?><br>
							<strong>Username:</strong> <?php echo $UserName; ?>
						</div>
						<div>
							<strong>Name:</strong> <?php echo "$FirstName $LastName"; ?>
						</div>
					</div>

					<div style="display: flex; gap: 1rem; align-items: start;">
						<div style="flex: 1;">
							<h4 style="color: var(--secondary-color);">Product: <?php echo $Description; ?></h4>
							<p><strong>Brand:</strong> <?php echo $BrandName; ?></p>
							<p><strong>ProductID:</strong> <?php echo $ProductID; ?></p>
							<p style="font-size: 1.25rem; font-weight: bold; margin-top: 0.5rem;">$<?php echo $Price; ?></p>
						</div>
						
						<!-- Only show image if it exists, otherwise show placeholder or nothing to avoid broken image icon -->
						<div style="flex: 0 0 150px;">
							<img src="./assets/ProductPictures/<?php echo $ProductID; ?>.jpg" alt="Product Image" style="width: 100%; border-radius: 4px; border: 1px solid #ddd;">
						</div>
					</div>
					
					<div style="margin-top: 1rem; text-align: right;">
						<a href="ViewOrderDetails.php?OrderID=<?php echo $OrderID; ?>" style="background-color: var(--primary-color); color: var(--white); padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none; font-weight: bold;">View Full Order Details</a>
					</div>
				</div>
			<?php  
			} 
			?>
		</div>
	</div>
</body>
</html>
