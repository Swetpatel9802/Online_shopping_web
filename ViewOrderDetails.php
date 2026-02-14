<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>TechShop Electronics - Order Details</title>
	<link rel="stylesheet" type="text/css" href="shopstyle.css" />
</head>

<body>

	<nav class="navbar">
		<div class="navbar-brand">Tech<span>Shop</span></div>
		<ul class="navbar-links">
			<li><a href="Homepage.php">Home</a></li>
			<li><a href="ProductList.php">Products</a></li>
			<li><a href="ViewCart.php">Cart</a></li>
			<li><a href="CustomerList.php">Customers</a></li>
			<li><a href="OrderList.php" class="active">Orders</a></li>
			<li><a href="SignUp.php">Sign Up</a></li>
		</ul>
	</nav>

	<div class="main-container">

		<?php

		include('functions.php');
		$cookieMessage = getCookieMessage();

		if ($cookieMessage != "") {
			echo "<div class='cookie-message'>$cookieMessage</div>";
		}

		// did the user provide an OrderID via the URL?
		if (isset($_GET['OrderID'])) {
			$UnsafeOrderID = $_GET['OrderID'];

			$dbh = connectToDatabase();

			// select the order details and customer details using INNER JOIN
			$statement = $dbh->prepare('
		SELECT * 
		FROM Orders 
		INNER JOIN Customers ON Customers.CustomerID = Orders.CustomerID 
		WHERE OrderID = ? ; 
	');
			$statement->bindValue(1, $UnsafeOrderID);
			$statement->execute();

			// did we get any results?
			if ($row1 = $statement->fetch(PDO::FETCH_ASSOC)) {
				// Output the Order Details.
				$FirstName = makeOutputSafe($row1['FirstName']);
				$LastName = makeOutputSafe($row1['LastName']);
				$OrderID = makeOutputSafe($row1['OrderID']);
				$UserName = makeOutputSafe($row1['UserName']);
				$Address = makeOutputSafe($row1['Address']);
				$City = makeOutputSafe($row1['City']);
				$TimeStamp = $row1['TimeStamp'];

				echo "<div class='order-details-card'>";
				echo "<div class='order-details-header'>";
				echo "<h2>Order #$OrderID</h2>";
				echo "</div>";
				echo "<div class='order-details-body'>";

				echo "<table>";
				echo "<tr><th>Username:</th><td>$UserName</td></tr>";
				echo "<tr><th>Customer Name:</th><td>$FirstName $LastName</td></tr>";
				echo "<tr><th>Address:</th><td>$Address</td></tr>";
				echo "<tr><th>City:</th><td>$City</td></tr>";
				echo "<tr><th>Order Date:</th><td>" . date("F j, Y - g:i A", $TimeStamp) . "</td></tr>";
				echo "</table>";

				echo "</div></div>";

				// Select all products in this order using INNER JOINs across 3 tables
				$statement2 = $dbh->prepare('
			SELECT * FROM OrderProducts 
			INNER JOIN Products ON Products.ProductID = OrderProducts.ProductID
			INNER JOIN Brands ON Brands.BrandID = Products.BrandID
			WHERE OrderID = ? ; 
		');
				$statement2->bindValue(1, $UnsafeOrderID);
				$statement2->execute();

				$totalPrice = 0;
				echo "<h2 class='mt-3'>Order Items</h2>";

				// loop over the products in this order. 
				while ($row2 = $statement2->fetch(PDO::FETCH_ASSOC)) {
					$ProductID = makeOutputSafe($row2['ProductID']);
					$Description = makeOutputSafe($row2['Description']);
					$Price = makeOutputSafe($row2['Price']);
					$BrandName = makeOutputSafe($row2['BrandName']);
					$BrandID = makeOutputSafe($row2['BrandID']);

					echo "<div class='cart-item'>";
					echo "<a href='ViewProduct.php?ProductID=$ProductID'><img src='./assets/ProductPictures/$ProductID.jpg' alt='$Description' /></a>";
					echo "<div class='item-details'>";
					echo "<h3>$Description</h3>";
					echo "<p>Brand: $BrandName</p>";
					echo "<img src='./assets/BrandPictures/$BrandID.jpg' alt='$BrandName' class='brand-logo' />";
					echo "</div>";
					echo "<div class='item-price'>\$$Price</div>";
					echo "</div>";

					// add the price to the totalPrice
					$totalPrice += $row2['Price'];
				}

				// Display the total price
				echo "<div class='cart-total'>Order Total: \$" . number_format($totalPrice, 2) . "</div>";
			} else {
				echo "<div class='empty-state'><div class='icon'>❓</div><h2>Order not found</h2></div>";
			}
		} else {
			echo "<div class='empty-state'><div class='icon'>❓</div><h2>No Order ID was provided</h2></div>";
		}
		?>

	</div>

	<div class="footer">
		&copy; 2026 TechShop Electronics. All rights reserved.
	</div>

</body>

</html>