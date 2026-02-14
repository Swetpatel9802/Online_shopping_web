<?php // <--- do NOT put anything before this PHP tag
include('functions.php');
$cookieMessage = getCookieMessage();
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>TechShop Electronics - Sign Up</title>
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
			<li><a href="OrderList.php">Orders</a></li>
			<li><a href="SignUp.php" class="active">Sign Up</a></li>
		</ul>
	</nav>

	<div class="main-container">
		<div class="page-header">
			<h1>Create Your Account</h1>
			<p>Sign up to start shopping with us today.</p>
		</div>

		<?php
		if ($cookieMessage != "") {
			echo "<div class='cookie-message'>$cookieMessage</div>";
		}
		?>

		<div class="signup-form">
			<form action="AddNewCustomer.php" method="POST">
				<fieldset>
					<legend>Account Information</legend>

					<div class="form-group">
						<label for="UserName">Username</label>
						<input type="text" id="UserName" name="UserName" placeholder="Choose a unique username"
							required />
					</div>
				</fieldset>

				<fieldset>
					<legend>Personal Details</legend>

					<div class="form-group">
						<label for="FirstName">First Name</label>
						<input type="text" id="FirstName" name="FirstName" placeholder="Enter your first name"
							required />
					</div>

					<div class="form-group">
						<label for="LastName">Last Name</label>
						<input type="text" id="LastName" name="LastName" placeholder="Enter your last name" required />
					</div>

					<div class="form-group">
						<label for="Address">Address</label>
						<input type="text" id="Address" name="Address" placeholder="Enter your street address"
							required />
					</div>

					<div class="form-group">
						<label for="City">City</label>
						<input type="text" id="City" name="City" placeholder="Enter your city" required />
					</div>
				</fieldset>

				<input type="submit" value="Create Account" />
			</form>
		</div>
	</div>

	<div class="footer">
		&copy; 2026 TechShop Electronics. All rights reserved.
	</div>

</body>

</html>