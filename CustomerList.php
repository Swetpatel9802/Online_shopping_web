<?php // <--- do NOT put anything before this PHP tag
include('functions.php');
$cookieMessage = getCookieMessage();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TechShop Electronics - Customers</title>
  <link rel="stylesheet" type="text/css" href="shopstyle.css" />
</head>

<body>

  <nav class="navbar">
    <div class="navbar-brand">Tech<span>Shop</span></div>
    <ul class="navbar-links">
      <li><a href="Homepage.php">Home</a></li>
      <li><a href="ProductList.php">Products</a></li>
      <li><a href="ViewCart.php">Cart</a></li>
      <li><a href="CustomerList.php" class="active">Customers</a></li>
      <li><a href="OrderList.php">Orders</a></li>
      <li><a href="SignUp.php">Sign Up</a></li>
    </ul>
  </nav>

  <div class="main-container">
    <div class="page-header">
      <h1>Customer List</h1>
      <p>All registered customers.</p>
    </div>

    <?php
    if ($cookieMessage != "") {
      echo "<div class='cookie-message'>$cookieMessage</div>";
    }
    ?>

    <table>
      <thead>
        <tr>
          <th>Customer ID</th>
          <th>Username</th>
          <th>Name</th>
          <th>Address</th>
          <th>City</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $dbh = connectToDatabase();

        // Prepare and execute database query to select all customers
        $statement = $dbh->prepare('SELECT * FROM Customers;');
        $statement->execute();

        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row['CustomerID'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row['UserName'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td>
              <?php echo htmlspecialchars($row['FirstName'], ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($row['LastName'], ENT_QUOTES, 'UTF-8'); ?>
            </td>
            <td><?php echo htmlspecialchars($row['Address'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row['City'], ENT_QUOTES, 'UTF-8'); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <div class="footer">
    &copy; 2026 TechShop Electronics. All rights reserved.
  </div>

</body>

</html>