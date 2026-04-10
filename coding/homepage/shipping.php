<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../loginpage/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if the user clicked the "Place Order" button
if (isset($_POST['place_order'])) {
    $address = $conn->real_escape_string($_POST['address']);
    $city = $conn->real_escape_string($_POST['city']);
    $postal_code = $conn->real_escape_string($_POST['postal_code']);
    $country = $conn->real_escape_string($_POST['country']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $payment_method = $conn->real_escape_string($_POST['payment']);

    // Begin transaction for order, shipping, and order items insertion
    $conn->begin_transaction();

    try {
        // Insert into orders table
        $orderSql = "INSERT INTO orders (user_id, address, phone, payment_method, order_date) 
                     VALUES ('$user_id', '$address', '$phone', '$payment_method', NOW())";
        $conn->query($orderSql);

        // Get the last inserted order ID
        $order_id = $conn->insert_id;

        // Insert into shipping table
        $shippingSql = "INSERT INTO shipping (order_id, shipping_address, city, postal_code, country, phone_number) 
                        VALUES ('$order_id', '$address', '$city', '$postal_code', '$country', '$phone')";
        $conn->query($shippingSql);

        // Fetch cart items for the user
        $cartSql = "SELECT * FROM cart WHERE user_id = '$user_id'";
        $cartResult = $conn->query($cartSql);

        if ($cartResult && $cartResult->num_rows > 0) {
            // Insert cart items into order_items
            while ($cartItem = $cartResult->fetch_assoc()) {
                $product_id = $cartItem['product_id'];
                $quantity = $cartItem['quantity'];

                // Fetch product price
                $productSql = "SELECT price FROM products WHERE id = '$product_id'";
                $productResult = $conn->query($productSql);
                $product = $productResult->fetch_assoc();
                $price = $product['price'];

                // Insert into order_items
                $orderItemSql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                                 VALUES ('$order_id', '$product_id', '$quantity', '$price')";
                $conn->query($orderItemSql);
            }
        }

        // Clear the cart
        $clearCartSql = "DELETE FROM cart WHERE user_id = '$user_id'";
        $conn->query($clearCartSql);

        // Commit transaction
        $conn->commit();

        // Redirect to order confirmation page
        header("Location: shipping.php?order_placed=true");
        exit();
    } catch (Exception $e) {
        // Rollback transaction on failure
        $conn->rollback();
        echo "Error placing the order: " . $e->getMessage();
    }
}

// Handle order confirmation display if redirected after successful order placement
$order_id = null;
if (isset($_GET['order_placed']) && $_GET['order_placed'] == 'true') {
    // Fetch the most recent order for the user
    $orderSql = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY order_date DESC LIMIT 1";
    $result = $conn->query($orderSql);
    if ($result && $result->num_rows > 0) {
        $order = $result->fetch_assoc();
        $order_id = $order['id'];
        $address = $order['address'];
        $phone = $order['phone'];
        $payment_method = $order['payment_method'];
        $order_date = $order['order_date'];

        // Fetch products related to this order
        $orderItemsSql = "SELECT p.name, p.price, oi.quantity, p.image 
                          FROM order_items oi 
                          JOIN products p ON oi.product_id = p.id 
                          WHERE oi.order_id = '$order_id'";
        $orderItemsResult = $conn->query($orderItemsSql);
        $orderItems = [];
        if ($orderItemsResult && $orderItemsResult->num_rows > 0) {
            while ($row = $orderItemsResult->fetch_assoc()) {
                $orderItems[] = $row;
            }
        }
    } else {
        echo "<script>alert('No order found');</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Information</title>
    <link rel="stylesheet" href="../homepage/cart.css">
    <link rel="stylesheet" href="../homepage/shipping.css">
    <script>
    // Client-side validation
    function validateForm() {
        let address = document.getElementById("address").value.trim();
        let city = document.getElementById("city").value.trim();
        let postal_code = document.getElementById("postal_code").value.trim();
        let country = document.getElementById("country").value.trim();
        let phone = document.getElementById("phone").value.trim();
        let payment = document.getElementById("payment").value.trim();
        let errors = [];

        if (address === "") errors.push("Address is required");
        if (city === "") errors.push("City is required");
        if (postal_code === "") errors.push("Postal Code is required");
        if (country === "") errors.push("Country is required");
        if (phone === "" || !/^[0-9]{10}$/.test(phone)) errors.push("Valid phone number is required");
        if (payment === "") errors.push("Payment method is required");

        if (errors.length > 0) {
            alert(errors.join("\n"));
            return false;
        }
        return true;
    }
    </script>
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
                <a href="../logout.php" class="btn">Log out</a>
            </div>
        </div>
    </nav>

    <!-- Shipping Information Form -->
    <?php if (!isset($order_id)): ?>
        <h1>Shipping Information</h1>
        <form action="shipping.php" method="POST" onsubmit="return validateForm()">
            <!-- Cart Items -->
            <?php
            $cartSql = "SELECT c.*, p.name, p.price, p.image FROM cart c
                        JOIN products p ON c.product_id = p.id
                        WHERE c.user_id = '$user_id'";
            $cartResult = $conn->query($cartSql);
            if ($cartResult && $cartResult->num_rows > 0): ?>
                <div class="cart-items">
                    <h2>Your Cart</h2>
                    <?php while ($item = $cartResult->fetch_assoc()): ?>
                        <div class="cart-item">
                            <img src='../admin/uploads/<?php echo $item['image']; ?>' alt='<?php echo $item['name']; ?>' width='100'>
                            <p>Name: <?php echo $item['name']; ?></p>
                            <p>Price: NPR <?php echo $item['price']; ?></p>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>

            <label for="address">Shipping Address:</label>
            <textarea name="address" id="address" required></textarea><br><br>

            <label for="city">City:</label>
            <input type="text" name="city" id="city" required><br><br>

            <label for="postal_code">Postal Code:</label>
            <input type="text" name="postal_code" id="postal_code" required><br><br>

            <label for="country">Country:</label>
            <input type="text" name="country" id="country" required><br><br>

            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" required><br><br>

            <label for="payment">Payment Method:</label>
            <select name="payment" id="payment" required>
                <option value="cash">Cash on Delivery</option>

            </select><br><br>

            <button type="submit" name="place_order">Place Order</button>
        </form>
    <?php endif; ?>

    <!-- Order Confirmation -->
    <?php if (isset($order_id)): ?>
        <h1>Order Confirmation</h1>
        <p><strong>Order ID:</strong> <?php echo $order_id; ?></p>
        <p><strong>Order Date:</strong> <?php echo $order_date; ?></p>
        <p><strong>Shipping Address:</strong> <?php echo $address; ?></p>
        <p><strong>Phone:</strong> <?php echo $phone; ?></p>
        <p><strong>Payment Method:</strong> <?php echo $payment_method; ?></p>

        <h2>Items in Your Order:</h2>
        <?php foreach ($orderItems as $item): ?>
            <div class="cart-item">
                <img src='../admin/uploads/<?php echo $item['image']; ?>' alt='<?php echo $item['name']; ?>' width='100'>
                <p>Name: <?php echo $item['name']; ?></p>
                <p>Price: NPR <?php echo $item['price']; ?></p>
                <p>Quantity: <?php echo $item['quantity']; ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
