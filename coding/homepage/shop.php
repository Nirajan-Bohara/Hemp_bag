<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../loginpage/login.php");
    exit();
}

// Fetch only active products with quantity > 0
$sql = "SELECT * FROM products WHERE status = 'active' AND quantity > 0";
$result = $conn->query($sql);
$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Handle Add to Cart form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $user_id = $_SESSION['user_id']; // Get user ID from session
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Check if the product is already in the cart
    $checkCartSql = "SELECT quantity FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $cartResult = $conn->query($checkCartSql);

    // Fetch the available product quantity
    $checkQuantitySql = "SELECT quantity FROM products WHERE id = '$product_id' AND status = 'active'";
    $quantityResult = $conn->query($checkQuantitySql);
    $productData = $quantityResult->fetch_assoc();

    if ($productData && $productData['quantity'] >= $quantity) {
        if ($cartResult && $cartResult->num_rows > 0) {
            // Product already in cart, update quantity
            $cartItem = $cartResult->fetch_assoc();
            $newQuantity = $cartItem['quantity'] + $quantity;
            $updateCartSql = "UPDATE cart SET quantity = '$newQuantity' WHERE user_id = '$user_id' AND product_id = '$product_id'";
            if ($conn->query($updateCartSql) === TRUE) {
                // Update product quantity
                $newProductQuantity = $productData['quantity'] - $quantity;
                $updateProductSql = "UPDATE products SET quantity = '$newProductQuantity' WHERE id = '$product_id'";
                $conn->query($updateProductSql);
                echo "<script>alert('Product quantity updated in cart!');</script>";
            } else {
                echo "<script>alert('Error updating cart: " . $conn->error . "');</script>";
            }
        } else {
            // Product not in cart, insert new entry
            $insertCartSql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')";
            if ($conn->query($insertCartSql) === TRUE) {
                // Update product quantity
                $newProductQuantity = $productData['quantity'] - $quantity;
                $updateProductSql = "UPDATE products SET quantity = '$newProductQuantity' WHERE id = '$product_id'";
                $conn->query($updateProductSql);
                echo "<script>alert('Product added to cart!');</script>";
            } else {
                echo "<script>alert('Error adding to cart: " . $conn->error . "');</script>";
            }
        }
    } else {
        echo "<script>alert('Error: Not enough quantity available!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HempBag Shop</title>
    <link rel="stylesheet" href="../homepage/shop.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="navdiv">
            <div class="logo">
                <a href="home.php"><img src="../homepage/image/logo.jpg" alt="Logo" class="logo-img"></a> 
            </div>
            <ul class="nav-links">
                    <li><a class="link" href="home.php">Home</a></li>
                    <li><a class="link" href="shop.php">Shop</a></li>
                    <li><a class="link" href="order.php">Orders</a></li>
                    <li><a class="link" href="About_Us.php">About Us</a></li>
                    <a href="../homepage/cart.php"><i class="bi bi-cart"></i></a>
                
            </ul>
            <div class="nav-buttons">
                <a href="../homepage/logout.php" class="btn">Log out</a>
            </div>
        </div>
    </nav>

    <!-- Dynamically showing products based on categories -->
    <h1 id="handbags">Handbags</h1>
    <div class="shop" id="shop">
        <?php
        foreach ($products as $product) {
            if ($product['category'] == 'Handbags') {
                echo "<div class='card'>";
                echo "<img src='../admin/uploads/" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>" . $product['description'] . "</p>";
                echo "<p>Price: NPR " . $product['price'] . "</p>"; // Updated currency symbol
                echo "<p>Quantity Left: " . $product['quantity'] . "</p>"; // Show available quantity
                echo "<p>Status: " . $product['status'] . "</p>"; // Show product status

                // Add to Cart form
                echo "<form method='post' action=''>";
                echo "<input type='hidden' name='product_id' value='" . $product['id'] . "'>";
                echo "<label for='quantity'>Quantity: </label>";
                echo "<input type='number' name='quantity' value='1' min='1' max='" . $product['quantity'] . "' required>"; // Limit max to available quantity
                echo "<button type='submit' name='add_to_cart'>Add to Cart</button>";
                echo "</form>";

                echo "</div>";
            }
        }
        ?>
    </div>

    <!-- Backpacks category -->
    <h1 id="backpacks">Backpacks</h1>
    <div class="shop" id="backpack">
        <?php
        foreach ($products as $product) {
            if ($product['category'] == 'Backpacks') {
                echo "<div class='card'>";
                echo "<img src='../admin/uploads/" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>" . $product['description'] . "</p>";
                echo "<p>Price: NPR " . $product['price'] . "</p>"; // Updated currency symbol
                echo "<p>Quantity Left: " . $product['quantity'] . "</p>"; // Show available quantity
                echo "<p>Status: " . $product['status'] . "</p>"; // Show product status

                // Add to Cart form
                echo "<form method='post' action=''>";
                echo "<input type='hidden' name='product_id' value='" . $product['id'] . "'>";
                echo "<label for='quantity'>Quantity: </label>";
                echo "<input type='number' name='quantity' value='1' min='1' max='" . $product['quantity'] . "' required>"; // Limit max to available quantity
                echo "<button type='submit' name='add_to_cart'>Add to Cart</button>";
                echo "</form>";

                echo "</div>";
            }
        }
        ?>
    </div>

    <!-- Accessories category -->
    <h1 id="accessories">Accessories</h1>
    <div class="shop" id="accessory">
        <?php
        foreach ($products as $product) {
            if ($product['category'] == 'Accessories') {
                echo "<div class='card'>";
                echo "<img src='../admin/uploads/" . $product['image'] . "' alt='" . $product['name'] . "'>";
                echo "<h2>" . $product['name'] . "</h2>";
                echo "<p>" . $product['description'] . "</p>";
                echo "<p>Price: NPR " . $product['price'] . "</p>"; // Updated currency symbol
                echo "<p>Quantity Left: " . $product['quantity'] . "</p>"; // Show available quantity
                echo "<p>Status: " . $product['status'] . "</p>"; // Show product status

                // Add to Cart form
                echo "<form method='post' action=''>";
                echo "<input type='hidden' name='product_id' value='" . $product['id'] . "'>";
                echo "<label for='quantity'>Quantity: </label>";
                echo "<input type='number' name='quantity' value='1' min='1' max='" . $product['quantity'] . "' required>"; // Limit max to available quantity
                echo "<button type='submit' name='add_to_cart'>Add to Cart</button>";
                echo "</form>";

                echo "</div>";
            }
        }
        ?>
    </div>

</body>
</html>
