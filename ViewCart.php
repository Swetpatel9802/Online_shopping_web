<?php // <--- do NOT put anything before this PHP tag

include('functions.php');

// get the cookieMessage, this must be done before any HTML is sent to the browser.
$cookieMessage = getCookieMessage();

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>TechShop Electronics - Shopping Cart</title>
	<link rel="stylesheet" type="text/css" href="shopstyle.css" />
</head>

<body>

	<nav class="navbar">
		<div class="navbar-brand">Tech<span>Shop</span></div>
		<ul class="navbar-links">
			<li><a href="Homepage.php">Home</a></li>
			<li><a href="ProductList.php">Products</a></li>
			<li><a href="ViewCart.php" class="active">Cart</a></li>
			<li><a href="CustomerList.php">Customers</a></li>
			<li><a href="OrderList.php">Orders</a></li>
			<li><a href="SignUp.php">Sign Up</a></li>
		</ul>
	</nav>

	<div class="main-container">
		<div class="page-header">
			<h1>Shopping Cart</h1>
			<p>Review your items before checkout.</p>
		</div>

		<?php
		if ($cookieMessage != "") {
			echo "<div class='cookie-message'>$cookieMessage</div>";
		}
		?>

		<?php
		// does the user have items in the shopping cart?
		if (isset($_COOKIE['ShoppingCart']) && $_COOKIE['ShoppingCart'] != '') {
			// split the cookie string into an array
			$productID_list = explode(",", $_COOKIE['ShoppingCart']);

			// remove duplicates to prevent primary key violations
			$productID_list = array_unique($productID_list);

			$dbh = connectToDatabase();

			// SQL with INNER JOIN to get product and brand info
			$statement = $dbh->prepare('
			SELECT * FROM Products 
			INNER JOIN Brands ON Brands.BrandID = Products.BrandID
			WHERE Products.ProductID = ?
		');

			$totalPrice = 0;

			// loop over the productIDs that were in the shopping cart.
			foreach ($productID_list as $productID) {
				$statement->bindValue(1, $productID);
				$statement->execute();

				// did we find a match?
				if ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
					$ProductID = htmlspecialchars($row['ProductID'], ENT_QUOTES, 'UTF-8');
					$Price = htmlspecialchars($row['Price'], ENT_QUOTES, 'UTF-8');
					$Description = htmlspecialchars($row['Description'], ENT_QUOTES, 'UTF-8');
					$BrandName = htmlspecialchars($row['BrandName'], ENT_QUOTES, 'UTF-8');

					// Output product information
					echo "<div class='cart-item'>";
					echo "<a href='ViewProduct.php?ProductID=$ProductID'><img src='./assets/ProductPictures/$ProductID.jpg' alt='$Description' /></a>";
					echo "<div class='item-details'>";
					echo "<h3>$Description</h3>";
					echo "<p>Brand: $BrandName</p>";
					echo "</div>";
					echo "<div class='item-price'>\$$Price</div>";
					echo "</div>";

					// add the price of this item to the totalPrice
					$totalPrice += $row['Price'];
				}
			}

			// Output the total price
			echo "<div class='cart-total'>Total: \$" . number_format($totalPrice, 2) . "</div>";

			?>
			<div class="checkout-section">
				<h3>Checkout</h3>
				<form action="ProcessOrder.php" method="POST" class="inline-form">
					<input type="text" name="UserName" placeholder="Enter your username to place order" required />
					<input type="submit" value="Confirm Order" />
				</form>
			</div>

			<form action="EmptyCart.php" method="POST" class="mt-2">
				<input type="submit" name="EmptyCart" value="Empty Shopping Cart" id="EmptyCart" class="btn-danger" />
			</form>
		<?php
		} else {
			echo "<div class='empty-state'>";
			echo "<div class='icon'>🛒</div>";
			echo "<h2>Your cart is empty</h2>";
			echo "<p>Browse our products and add items to your cart.</p>";
			echo "<a href='ProductList.php' class='btn btn-primary mt-2' style='display:inline-block;margin-top:1rem;'>Browse Products</a>";
			echo "</div>";
		}
		?>
	</div>

	<div class="footer">
		&copy; 2026 TechShop Electronics. All rights reserved.
	</div>

</body>

</html>