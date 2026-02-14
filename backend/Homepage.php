<?php
	include('functions.php');
	$cookieMessage = getCookieMessage();
	$dbh = connectToDatabase();
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8" /> 
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Khalid's Electronics - Welcome</title>
	<link rel="stylesheet" type="text/css" href="shopstyle.css" />
</head>
<body>
	<header>
		<h1>Khalid's Electronics</h1>
		<nav style="margin-top: 1rem;">
			<a href="Homepage.php" style="font-weight: 600; color: var(--primary-color);">Home</a> | 
			<a href="CustomerList.php" style="font-weight: 600; color: var(--primary-color);">Customers</a> |
			<a href="ViewCart.php" style="font-weight: 600; color: var(--primary-color);">View Cart 🛒</a>
		</nav>
	</header>

	<div class="container">
		<?php
			// display any cookie messages.
			if ($cookieMessage && $cookieMessage != "") {
				echo "<div class='cookie-message'>$cookieMessage</div>";
			}
		?>

		<!-- Search Box -->
		<div class="search-container">
			<form action="Homepage.php" method="GET" style="display: flex; gap: 0.5rem;">
				<input type="text" name="search" class="search-input" placeholder="Search for products..." required value="<?php if(isset($_GET['search'])) echo makeOutputSafe($_GET['search']); ?>">
				<button type="submit" class="search-btn">Search</button>
			</form>
		</div>

		<!-- Choice Selection: CSS Animated Slider -->
		<div class="slider-container">
			<div class="slider-wrapper">
				<div class="slide">
					<div class="slide-content">
						<h2>Summer Sale</h2>
						<p>Get up to 50% off on premium electronics</p>
						<span class="cta-btn">Shop Now</span>
					</div>
				</div>
				<div class="slide">
					<div class="slide-content">
						<h2>New Arrivals</h2>
						<p>Discover the latest technology trends</p>
						<span class="cta-btn">See More</span>
					</div>
				</div>
				<div class="slide">
					<div class="slide-content">
						<h2>Best Sellers</h2>
						<p>Our most popular products this week</p>
						<span class="cta-btn">Explore</span>
					</div>
				</div>
			</div>
		</div>

		<!-- Dynamic Content: Products -->
		<div style="text-align: center; margin: 3rem 0 1rem;">
			<h2>Our Products</h2>
			<p>Explore our wide range of electronics</p>
		</div>

		<div class="products-grid">
			<?php
			$dbh = connectToDatabase();
			$sql = "SELECT * FROM Products";
			$params = [];

			if(isset($_GET['search']) && !empty($_GET['search'])) {
				$sql .= " WHERE Description LIKE ?";
				$params[] = "%" . $_GET['search'] . "%";
			}

			$statement = $dbh->prepare($sql);
			$statement->execute($params);

			while($row = $statement->fetch(PDO::FETCH_ASSOC))
			{
				$ProductID = makeOutputSafe($row['ProductID']);
				$Description = makeOutputSafe($row['Description']);
				$Price = makeOutputSafe($row['Price']);
				// Assuming there is a Picture column or we use a default
				// $Picture = makeOutputSafe($row['Picture']); 
				
				echo "<a href='ViewProduct.php?ProductID=$ProductID' class='product-card' style='text-decoration: none; color: inherit; display: block;'>";
				echo "<h3>$Description</h3>";
				echo "<p class='price' style='color: var(--secondary-color); font-weight: bold; font-size: 1.2rem; margin-top: 0.5rem;'>$$Price</p>";
				echo "<button style='margin-top: 1rem; padding: 0.5rem 1rem; background-color: var(--primary-color); color: white; border: none; border-radius: 4px; cursor: pointer;'>View Details</button>";
				echo "</a>";
			}
			?>
		</div>
	</div>

	<footer>
		<p>&copy; <?php echo date("Y"); ?> Khalid's Electronics. All rights reserved.</p>
	</footer>
</body>
</html>