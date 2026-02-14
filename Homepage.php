<?php // <--- do NOT put anything before this PHP tag
include('functions.php');
$cookieMessage = getCookieMessage();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>TechShop Electronics - Home</title>
	<link rel="stylesheet" type="text/css" href="shopstyle.css" />
</head>

<body>

	<nav class="navbar">
		<div class="navbar-brand">Tech<span>Shop</span></div>
		<ul class="navbar-links">
			<li><a href="Homepage.php" class="active">Home</a></li>
			<li><a href="ProductList.php">Products</a></li>
			<li><a href="ViewCart.php">Cart</a></li>
			<li><a href="CustomerList.php">Customers</a></li>
			<li><a href="OrderList.php">Orders</a></li>
			<li><a href="SignUp.php">Sign Up</a></li>
		</ul>
	</nav>

	<div class="main-container">
		<?php
		if ($cookieMessage != "") {
			echo "<div class='cookie-message'>$cookieMessage</div>";
		}
		?>

		<div class="hero-section">
			<h1>Welcome to TechShop Electronics</h1>
			<p>Discover the latest electronics and gadgets at unbeatable prices. Shop from top brands with fast
				delivery.</p>
			<form action="ProductList.php" method="GET" class="search-box">
				<input name="search" type="text" placeholder="Search for products..." />
				<input type="submit" value="Search" />
			</form>
		</div>

		<div class="features-grid">
			<div class="feature-card">
				<div class="icon">🛒</div>
				<h3>Wide Selection</h3>
				<p>Browse hundreds of products from top manufacturers and brands.</p>
			</div>
			<div class="feature-card">
				<div class="icon">⚡</div>
				<h3>Fast Checkout</h3>
				<p>Simple and secure ordering process. Shop with confidence.</p>
			</div>
			<div class="feature-card">
				<div class="icon">🏷️</div>
				<h3>Best Prices</h3>
				<p>Competitive pricing on all electronics and accessories.</p>
			</div>
			<div class="feature-card">
				<div class="icon">📦</div>
				<h3>Quick Delivery</h3>
				<p>Fast and reliable shipping to your doorstep.</p>
			</div>
		</div>

		<div class="text-center mt-3">
			<a href="ProductList.php"><button class="btn btn-primary">Browse All Products</button></a>
		</div>
	</div>

	<div class="footer">
		&copy; 2026 TechShop Electronics. All rights reserved.
	</div>

</body>

</html>