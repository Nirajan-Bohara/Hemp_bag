<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../loginpage/login.php");
    exit();
}

// Fetch only active products with quantity > 0
$sql = "SELECT * FROM products WHERE status = 'active' AND quantity > 0";  // Updated query to exclude zero-quantity products
$result = $conn->query($sql);
$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Handle Add to Cart and Buy Now form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id']; // Get 
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Fetch the available product quantity
    $checkQuantitySql = "SELECT quantity, price FROM products WHERE id = '$product_id' AND status = 'active'";
    $quantityResult = $conn->query($checkQuantitySql);
    $productData = $quantityResult->fetch_assoc();

    if ($productData && $productData['quantity'] >= $quantity) {
        // Check if the product is already in the cart
        $checkCartSql = "SELECT quantity FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
        $cartResult = $conn->query($checkCartSql);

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

        // If "Buy Now" clicked, redirect to shipping page
        if (isset($_POST['buy_now'])) {
            header("Location: shipping.php");
            exit();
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
    <title>BagShop</title>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../homepage/home.css">

    <style>
        /* Add the CSS for the Backpacks section here */
        .shop {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            padding: 20px;
            background-color: #f9f9f9;
        }

        .card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin: 15px;
            padding: 20px;
            max-width: 300px;
            text-align: center;
        }

        .card img {
            border-radius: 8px;
            height: auto;
            width: 100%;
            max-height: 200px;
        }

        .card h2 {
            font-size: 1.5em;
            color: #333;
            margin bottom: 10px;
        }

        .card p {
            font-size: 1em;
            color: #555;
            margin: 5px 0;
        }

        .card form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card input[type="number"] {
            width: 50px;
            margin: 10px 0;
            padding: 5px;
        }

        .card button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }

        .card button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <!-- Header / Navbar -->
    <header>
        <nav class="navbar">
            <div class="navdiv">
                <div class="logo">
                    <a href="home.html">
                        <img src="../homepage/image/logo.jpg" alt="BagShop Logo" class="logo-img">
                    </a>
                </div>
                <ul class="nav-links">
                    <li><a class="link" href="home.php">Home</a></li>
                    <li><a class="link" href="shop.php">Shop</a></li>
                    <li><a class="link" href="order.php">Orders</a></li>
                    <li><a class="link" href="About_Us.php">About Us</a></li>
                    <a href="../homepage/cart.php"><i class="bi bi-cart"></i></a>
                </ul>
                <div class="nav-buttons">
                    <a href="../homepage/logout.php" class="btn logout-btn">Log Out</a>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-container">
                <img src="../homepage/image/homep.png" alt="Collection of hemp bags on display" class="hero-image">
                <div class="hero-text">
                    <span>Innovation and Style</span>
                    <h1>The Best Hemp Bag Collections</h1>
                    <a href="shop.php" class="btn">Shop Now</a>
                </div>
            </div>
        </section>
    </header>

    <!-- Main Section -->
    <main>
        <section class="shop" id="backpack">
            <h2>Our Backpacks</h2>
            <?php foreach ($products as $product): ?>
                <!-- This check ensures that the product is visible only if it has a quantity > 0 -->
                <?php if ($product['category'] === 'Backpacks' && $product['quantity'] > 0): ?>
                    <div class="card">
                        <img src="../admin/uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                        <h2><?php echo $product['name']; ?></h2>
                        <p><?php echo $product['description']; ?></p>
                        <p>Price: NPR <?php echo $product['price']; ?></p>
                        <p>Quantity Left: <?php echo $product['quantity']; ?></p>
                        <p>Status: <?php echo $product['status']; ?></p>
                        <form method="post" action="">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <label for="quantity">Quantity: </label>
                            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>" required>
                            <button type="submit" name="add_to_cart">Add to Cart</button>
                        </form>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 BagShop. All rights reserved.</p>
    </footer>
</body>
</html>
