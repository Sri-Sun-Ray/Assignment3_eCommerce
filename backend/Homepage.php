<?php // <--- do NOT put anything before this PHP tag
	include('functions.php');
	$cookieMessage = getCookieMessage();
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
		<h1>Welcome to Khalid's Electronics</h1>
		<nav style="margin-top: 1rem;">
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
				<input type="text" name="search" class="search-input" placeholder="Search for products..." required>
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

		<!-- Additional Content: Featured Categories -->
		<div style="text-align: center; margin: 3rem 0 1rem;">
			<h2>Featured Categories</h2>
			<p>Explore our wide range of products</p>
		</div>

		<div class="products-grid">
			<div class="product-card">
				<h3>💻 Laptops</h3>
				<p>High-performance machines for work and gaming.</p>
			</div>
			<div class="product-card">
				<h3>📱 Smartphones</h3>
				<p>Stay connected with the latest flagship devices.</p>
			</div>
			<div class="product-card">
				<h3>🎧 Audio</h3>
				<p>Immersive sound with premium headphones and speakers.</p>
			</div>
			<div class="product-card">
				<h3>🎮 Gaming</h3>
				<p>Consoles, accessories, and games for every player.</p>
			</div>
		</div>
	</div>

	<footer>
		<p>&copy; <?php echo date("Y"); ?> Khalid's Electronics. All rights reserved.</p>
	</footer>
</body>
</html>