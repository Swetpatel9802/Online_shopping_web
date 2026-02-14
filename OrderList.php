<?php // <--- do NOT put anything before this PHP tag
include('functions.php');
$cookieMessage = getCookieMessage();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TechShop Electronics - Orders</title>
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
    <div class="page-header">
      <h1>Order List</h1>
      <p>View all placed orders.</p>
    </div>

    <?php
    if ($cookieMessage != "") {
      echo "<div class='cookie-message'>$cookieMessage</div>";
    }
    ?>

    <?php
    $dbh = connectToDatabase();

    // SQL with INNER JOINs to get orders, customer info, order products, product details, and brand info
    $statement = $dbh->prepare('
		SELECT Orders.OrderID, Customers.CustomerID, Customers.UserName, Customers.FirstName, Customers.LastName,
			   OrderProducts.ProductID, Products.Description, Products.Price, Brands.BrandName
		FROM Orders 
		INNER JOIN Customers ON Customers.CustomerID = Orders.CustomerID
		INNER JOIN OrderProducts ON OrderProducts.OrderID = Orders.OrderID
		INNER JOIN Products ON Products.ProductID = OrderProducts.ProductID
		INNER JOIN Brands ON Brands.BrandID = Products.BrandID
		ORDER BY Orders.OrderID DESC;
	');
    $statement->execute();

    while ($row = $statement->fetch(PDO::FETCH_ASSOC)) { ?>
      <div class="order-card">
        <div class="order-card-header">
          Order #<?php echo htmlspecialchars($row['OrderID'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <div class="order-card-body">
          <table>
            <tr>
              <td><strong>Customer ID:</strong></td>
              <td><?php echo htmlspecialchars($row['CustomerID'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
              <td><strong>Username:</strong></td>
              <td><?php echo htmlspecialchars($row['UserName'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
              <td><strong>Customer Name:</strong></td>
              <td>
                <?php echo htmlspecialchars($row['FirstName'], ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($row['LastName'], ENT_QUOTES, 'UTF-8'); ?>
              </td>
            </tr>
            <tr>
              <td><strong>Product:</strong></td>
              <td>
                <a
                  href="ViewProduct.php?ProductID=<?php echo htmlspecialchars($row['ProductID'], ENT_QUOTES, 'UTF-8'); ?>">
                  <img
                    src="./assets/ProductPictures/<?php echo htmlspecialchars($row['ProductID'], ENT_QUOTES, 'UTF-8'); ?>.jpg"
                    alt="Product" style="max-width:80px;display:inline-block;vertical-align:middle;margin-right:10px;" />
                </a>
                <?php echo htmlspecialchars($row['Description'], ENT_QUOTES, 'UTF-8'); ?>
              </td>
            </tr>
            <tr>
              <td><strong>Brand:</strong></td>
              <td><?php echo htmlspecialchars($row['BrandName'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
              <td><strong>Price:</strong></td>
              <td>$<?php echo htmlspecialchars($row['Price'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
          </table>
          <div style="text-align:right;margin-top:1rem;">
            <a href="ViewOrderDetails.php?OrderID=<?php echo htmlspecialchars($row['OrderID'], ENT_QUOTES, 'UTF-8'); ?>">
              <button class="btn btn-primary">View Order Details</button>
            </a>
          </div>
        </div>
      </div>
    <?php } ?>

  </div>

  <div class="footer">
    &copy; 2026 TechShop Electronics. All rights reserved.
  </div>

</body>

</html>