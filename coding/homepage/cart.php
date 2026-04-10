<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../loginpage/login.php");
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user_id']; // Fetch the user ID from the session

// Handle Add to Cart form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Check if enough quantity is available
    $checkQuantitySql = "SELECT quantity FROM products WHERE id = '$product_id' AND status = 'active'";
    $quantityResult = $conn->query($checkQuantitySql);
    $productData = $quantityResult->fetch_assoc();

    if ($productData && $productData['quantity'] >= $quantity) {
        // Check if product is already in the cart
        $checkCartSql = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
        $cartResult = $conn->query($checkCartSql);

        if ($cartResult->num_rows > 0) {
            // If product is already in the cart, update the quantity
            $cartRow = $cartResult->fetch_assoc();
            $newQuantity = $cartRow['quantity'] + $quantity;
            if ($productData['quantity'] >= $newQuantity) {
                $updateCartSql = "UPDATE cart SET quantity = '$newQuantity' WHERE user_id = '$user_id' AND product_id = '$product_id'";
                $conn->query($updateCartSql);
                echo "<script>alert('Product added to cart!');</script>";
            } else {
                echo "<script>alert('Error: Not enough quantity available!');</script>";
            }
        } else {
            // If product is not in the cart, insert a new row
            $insertCartSql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')";
            $conn->query($insertCartSql);
            echo "<script>alert('Product added to cart!');</script>";
        }
    } else {
        echo "<script>alert('Error: Not enough quantity available!');</script>";
    }
}

// Handle Remove from Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_from_cart'])) {
    $cart_id = $_POST['cart_id'];

    // Remove item from cart
    $sql = "DELETE FROM cart WHERE id = '$cart_id' AND user_id = '$user_id'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Item removed from cart!');</script>";
        // Refresh the page
        header("Location: cart.php");
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

// Handle Update Cart Quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $cart_id = $_POST['cart_id'];
    $quantity = $_POST['quantity'];

    // Fetch product ID from the cart item
    $fetchProductSql = "SELECT product_id FROM cart WHERE id = '$cart_id' AND user_id = '$user_id'";
    $fetchProductResult = $conn->query($fetchProductSql);
    $cartItem = $fetchProductResult->fetch_assoc();

    if ($cartItem) {
        $product_id = $cartItem['product_id'];

        // Check if enough quantity is available
        $checkQuantitySql = "SELECT quantity FROM products WHERE id = '$product_id' AND status = 'active'";
        $quantityResult = $conn->query($checkQuantitySql);
        $productData = $quantityResult->fetch_assoc();

        if ($productData && $productData['quantity'] >= $quantity) {
            // Ensure the quantity is valid
            if ($quantity > 0) {
                $updateQuantitySql = "UPDATE cart SET quantity = '$quantity' WHERE id = '$cart_id' AND user_id = '$user_id'";
                $conn->query($updateQuantitySql);
                echo "<script>alert('Cart updated!');</script>";
            } else {
                echo "<script>alert('Invalid quantity!');</script>";
            }
        } else {
            echo "<script>alert('Error: Not enough quantity available!');</script>";
        }
    } else {
        echo "<script>alert('Error: Invalid cart item!');</script>";
    }
}

// Fetch cart items
$sql = "SELECT c.*, p.name, p.price, p.image FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = '$user_id'";
$result = $conn->query($sql);
$cartItems = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HempBag Shop - Cart</title>
    <link rel="stylesheet" href="../homepage/cart.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="navdiv">
            <div class="logo">
                <a href="home.php"><img src="../homepage/image/logo.jpg" alt="Logo" class="logo-img"></a> 
            </div>
            <ul class="nav-links">
                <li>
                    <a class="link" href="home.php">Home</a>
                    <a class="link" href="shop.php">Shop</a>
                    <a class="link" href="About_Us.php">About Us</a>
                    <a href="cart.php"><i class="bi bi-cart"></i></a>
                </li>
            </ul>
            <div class="nav-buttons">
                <a href="../homepage/logout.php" class="btn">Log out</a>
            </div>
        </div>
    </nav>

    <!-- Cart Items -->
    <h1>Your Cart</h1>
    <div class="cart-container">
        <?php if (!empty($cartItems)): ?>
            <table>
                <tr>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td><img src='../admin/uploads/<?php echo $item['image']; ?>' alt='<?php echo $item['name']; ?>' width='100'></td>
                        <td><?php echo $item['name']; ?></td>
                        <td>NPR <?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <!-- Update Quantity Form -->
                            <form method='post' action=''>
                                <input type='hidden' name='cart_id' value='<?php echo $item['id']; ?>'>
                                <input type='number' name='quantity' value='<?php echo $item['quantity']; ?>' min='1' required>
                                <button type='submit' name='update_cart'>Update</button>
                            </form>
                        </td>
                        <td>
                            <!-- Remove Item Form -->
                            <form method='post' action=''>
                                <input type='hidden' name='cart_id' value='<?php echo $item['id']; ?>'>
                                <button type='submit' name='remove_from_cart'>Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <!-- Checkout Button -->
            <form action="shipping.php" method="POST">
                <button type="submit" name="buy_now">Proceed to Checkout</button>
            </form>

        <?php else: ?>
            <p>Your cart is empty! <a href="shop.php">Browse our products</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
