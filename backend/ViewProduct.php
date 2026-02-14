<?php
	include('functions.php');
	$cookieMessage = getCookieMessage();
	
	// did the user provided a ProductID via the URL?
	if(isset($_GET['ProductID']))
	{
		$UnsafeProductID = $_GET['ProductID'];
		$dbh = connectToDatabase();
		
		// select the product details.
		$statement = $dbh->prepare('
			SELECT * 
			FROM Products 
			INNER JOIN Brands ON Products.BrandID = Brands.BrandID
			WHERE ProductID = ? ; 
		');
		$statement->bindValue(1, $UnsafeProductID);
		$statement->execute();
		
		// did we get any results?
		if($row = $statement->fetch(PDO::FETCH_ASSOC))
		{
			$ProductID = makeOutputSafe($row['ProductID']); 
			$Description = makeOutputSafe($row['Description']); 
			$Price = makeOutputSafe($row['Price']); 
			$BrandName = makeOutputSafe($row['BrandName']); 
			$BrandID = makeOutputSafe($row['BrandID']);
		}
		else
		{
			echo "System Error: ProductID not found";
			die();
		}
	}
	else
	{
		echo "System Error: ProductID was not provided";
		die();
	}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8" /> 
	<title>Khalid's Electronics - <?php echo $Description; ?></title>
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
		
		<div style="display: flex; gap: 3rem; background: var(--white); padding: 3rem; border-radius: 12px; box-shadow: var(--card-shadow); flex-wrap: wrap;">
			<div style="flex: 1; min-width: 300px;">
				<img src="./assets/ProductPictures/<?php echo $ProductID; ?>.jpg" alt="<?php echo $Description; ?>" style="width: 100%; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
				
				<!-- Brand Info -->
				<div style="display: flex; align-items: center; gap: 1rem; margin-top: 2rem;">
					<img src="./assets/BrandPictures/<?php echo $BrandID; ?>.jpg" alt="<?php echo $BrandName; ?>" style="width: 50px; height: 50px; object-fit: contain;">
					<h3 style="color: #6B7280;"><?php echo $BrandName; ?></h3>
				</div>
			</div>
			
			<div style="flex: 1; min-width: 300px; display: flex; flex-direction: column;">
				<h2 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--text-color);"><?php echo $Description; ?></h2>
				
				<p style="font-size: 2rem; color: var(--primary-color); font-weight: bold; margin-bottom: 2rem;">$<?php echo $Price; ?></p>
				
				<div style="margin-top: auto;">
					<form action="AddToCart.php" method="POST">
						<input type="hidden" name="BuyButton" value="true">
						<!-- Pass ProductID in URL as expected by AddToCart.php logic: if(!isset($_GET['ProductID'])) ... -->
					</form>
					
					<!-- AddToCart.php expects ProductID in GET and BuyButton in POST, 
						 or implies the form action has the GET param. 
						 Let's check AddToCart.php again. 
						 It checks if(!isset($_POST['BuyButton'])) AND if(!isset($_GET['ProductID'])).
						 So we need a form that POSTs to AddToCart.php?ProductID=...
					-->
					<form action="AddToCart.php?ProductID=<?php echo $ProductID; ?>" method="POST">
						<button type="submit" name="BuyButton" style="width: 100%; padding: 1.5rem; background-color: var(--secondary-color); color: white; border: none; border-radius: 8px; font-size: 1.25rem; font-weight: bold; cursor: pointer; transition: transform 0.2s;">
							Add to Cart 🛒
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<footer>
		<p>&copy; <?php echo date("Y"); ?> Khalid's Electronics. All rights reserved.</p>
	</footer>
</body>
</html>
