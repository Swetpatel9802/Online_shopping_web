<?php // <--- do NOT put anything before this PHP tag
include('functions.php');
$cookieMessage = getCookieMessage();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>TechShop Electronics - Products</title>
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
		<div class="page-header">
			<h1>Products</h1>
			<p>Browse our full range of electronics and accessories.</p>
		</div>

		<?php
		if ($cookieMessage != "") {
			echo "<div class='cookie-message'>$cookieMessage</div>";
		}
		?>

		<?php
		// Search handling
		if (isset($_GET['search'])) {
			$searchString = $_GET['search'];
		} else {
			$searchString = "";
		}

		$safeSearchString = htmlspecialchars($searchString, ENT_QUOTES, "UTF-8");
		$SqlSearchString = "%$safeSearchString%";

		// Pagination handling
		if (isset($_GET['page'])) {
			$currentPage = intval($_GET['page']);
		} else {
			$currentPage = 0;
		}

		// Sorting handling (Task 4)
		if (isset($_GET['sort'])) {
			$sortOption = $_GET['sort'];
		} else {
			$sortOption = "popularity";
		}
		?>

		<div class="controls-bar">
			<form method="GET" action="ProductList.php" class="search-box">
				<input name="search" type="text" value="<?php echo $safeSearchString; ?>"
					placeholder="Search products..." />
				<input type="hidden" name="sort"
					value="<?php echo htmlspecialchars($sortOption, ENT_QUOTES, 'UTF-8'); ?>" />
				<input type="submit" value="Search" />
			</form>

			<form method="GET" action="ProductList.php">
				<input type="hidden" name="search" value="<?php echo $safeSearchString; ?>" />
				<input type="hidden" name="page" value="0" />
				<label for="sort">Sort by:</label>
				<select name="sort" id="sort" onchange="this.form.submit()">
					<option value="popularity" <?php if ($sortOption == "popularity")
						echo "selected"; ?>>Popularity
					</option>
					<option value="price_low" <?php if ($sortOption == "price_low")
						echo "selected"; ?>>Price: Low to High
					</option>
					<option value="price_high" <?php if ($sortOption == "price_high")
						echo "selected"; ?>>Price: High to
						Low</option>
					<option value="name_az" <?php if ($sortOption == "name_az")
						echo "selected"; ?>>Name: A-Z</option>
				</select>
			</form>
		</div>

		<div class="product-grid">
			<?php
			$dbh = connectToDatabase();

			// Task 4: Use multiple prepare() statements with if/elseif - NO variables in SQL
			if ($sortOption == "price_low") {
				$statement = $dbh->prepare('SELECT Products.ProductID, Products.Price, Products.Description FROM Products LEFT JOIN OrderProducts 
				ON OrderProducts.ProductID = Products.ProductID
				WHERE Products.Description LIKE ? 
				GROUP BY Products.ProductID 
				ORDER BY Products.Price ASC
				LIMIT 10 
				OFFSET ? * 10
				;');
			} elseif ($sortOption == "price_high") {
				$statement = $dbh->prepare('SELECT Products.ProductID, Products.Price, Products.Description FROM Products LEFT JOIN OrderProducts 
				ON OrderProducts.ProductID = Products.ProductID
				WHERE Products.Description LIKE ? 
				GROUP BY Products.ProductID 
				ORDER BY Products.Price DESC
				LIMIT 10 
				OFFSET ? * 10
				;');
			} elseif ($sortOption == "name_az") {
				$statement = $dbh->prepare('SELECT Products.ProductID, Products.Price, Products.Description FROM Products LEFT JOIN OrderProducts 
				ON OrderProducts.ProductID = Products.ProductID
				WHERE Products.Description LIKE ? 
				GROUP BY Products.ProductID 
				ORDER BY Products.Description ASC
				LIMIT 10 
				OFFSET ? * 10
				;');
			} else {
				// Default: popularity (most ordered first)
				$statement = $dbh->prepare('SELECT Products.ProductID, Products.Price, Products.Description FROM Products LEFT JOIN OrderProducts 
				ON OrderProducts.ProductID = Products.ProductID
				WHERE Products.Description LIKE ? 
				GROUP BY Products.ProductID 
				ORDER BY COUNT(OrderProducts.OrderID) DESC
				LIMIT 10 
				OFFSET ? * 10
				;');
			}

			$statement->bindValue(1, $SqlSearchString);
			$statement->bindValue(2, $currentPage);
			$statement->execute();

			while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
				$ProductID = htmlspecialchars($row['ProductID'], ENT_QUOTES, 'UTF-8');
				$Price = htmlspecialchars($row['Price'], ENT_QUOTES, 'UTF-8');
				$Description = htmlspecialchars($row['Description'], ENT_QUOTES, 'UTF-8');

				echo "<div class='productBox'>";
				echo "<a href='ViewProduct.php?ProductID=$ProductID'><img src='./assets/ProductPictures/$ProductID.jpg' alt='$Description' /></a>";
				echo "<div class='product-name'>$Description</div>";
				echo "<div class='product-price'>\$$Price</div>";
				echo "</div> \n";
			}
			?>
		</div>

		<div class="pagination">
			<?php
			$safeSortOption = htmlspecialchars($sortOption, ENT_QUOTES, 'UTF-8');
			$previousPage = $currentPage - 1;
			if ($previousPage >= 0) {
				echo "<a href='ProductList.php?page=$previousPage&search=$safeSearchString&sort=$safeSortOption'>&laquo; Previous</a>";
			}
			$nextPage = $currentPage + 1;
			echo "<a href='ProductList.php?page=$nextPage&search=$safeSearchString&sort=$safeSortOption'>Next &raquo;</a>";
			?>
		</div>
	</div>

	<div class="footer">
		&copy; 2026 TechShop Electronics. All rights reserved.
	</div>

</body>

</html>