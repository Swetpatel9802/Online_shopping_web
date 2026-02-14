<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>TechShop Electronics - Product Details</title>
	<link rel="stylesheet" type="text/css" href="shopstyle.css" />
</head>

<body>

	<nav class="navbar">
		<div class="navbar-brand">Tech<span>Shop</span></div>
		<ul class="navbar-links">
			<li><a href="Homepage.php">Home</a></li>
			<li><a href="ProductList.php" class="active">Products</a></li>
			<li><a href="ViewCart.php">Cart</a></li>
			<li><a href="CustomerList.php">Customers</a></li>
			<li><a href="OrderList.php">Orders</a></li>
			<li><a href="SignUp.php">Sign Up</a></li>
		</ul>
	</nav>

	<div class="main-container">
		<?php
		include('functions.php');

		if (isset($_GET['ProductID'])) {
			$productIDURL = $_GET['ProductID'];

			$dbh = connectToDatabase();

			$statement = $dbh->prepare('SELECT * FROM Products INNER JOIN Brands
			ON Brands.BrandID = Products.BrandID
			WHERE Products.ProductID = ? ');

			$statement->bindValue(1, $productIDURL);
			$statement->execute();

			if ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
				$ProductID = htmlspecialchars($row['ProductID'], ENT_QUOTES, 'UTF-8');
				$Price = htmlspecialchars($row['Price'], ENT_QUOTES, 'UTF-8');
				$Description = htmlspecialchars($row['Description'], ENT_QUOTES, 'UTF-8');
				$BrandName = htmlspecialchars($row['BrandName'], ENT_QUOTES, 'UTF-8');
				$BrandID = htmlspecialchars($row['BrandID'], ENT_QUOTES, 'UTF-8');

				echo "<div class='product-detail'>";
				echo "<div>";
				echo "<img src='./assets/ProductPictures/$ProductID.jpg' alt='$Description' />";
				echo "<img src='./assets/BrandPictures/$BrandID.jpg' alt='$BrandName' class='brand-logo' />";
				echo "</div>";
				echo "<div class='product-info'>";
				echo "<h2>$Description</h2>";
				echo "<p class='brand'>Brand: $BrandName</p>";
				echo "<p class='price'>\$$Price</p>";

				// Buy button - form POSTs to AddToCart.php with ProductID in URL
				echo "<form method='POST' action='AddToCart.php?ProductID=$ProductID'>";
				echo "<input type='submit' name='BuyButton' value='Add to Cart' class='btn-buy' />";
				echo "</form>";

				echo "</div>";
				echo "</div>";
			} else {
				echo "<div class='empty-state'><div class='icon'>❓</div><h2>Unknown Product ID</h2></div>";
			}
		} else {
			echo "<div class='empty-state'><div class='icon'>❓</div><h2>No ProductID provided!</h2></div>";
		}
		?>
	</div>

	<div class="footer">
		&copy; 2026 TechShop Electronics. All rights reserved.
	</div>

</body>

</html>