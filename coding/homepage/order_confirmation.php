<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../loginpage/login.php");
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user_id'];

// Get the most recent order details for confirmation
$sql = "SELECT o.id AS order_id, o.order_date, s.shipping_address, s.city, s.postal_code, s.country, s.phone_number
        FROM orders o
        JOIN shipping s ON o.id = s.order_id
        WHERE o.user_id = '$user_id' ORDER BY o.order_date DESC LIMIT 1";
$orderResult = $conn->query($sql);
$order = $orderResult->fetch_assoc();

if (!$order) {
    echo "<script>alert('No order found.'); window.location.href='cart.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="../homepage/order  .css"> <!-- Your custom styles -->
</head>
<body>

    <nav class="navbar">
        <div class="navdiv">
            <div class="logo">
                <a href="home.html"><img src="../homepage/image/logo.jpg" alt="Logo" class="logo-img"></a> 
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
                <a href="../logout.php" class="btn">Log out</a>
            </div>
        </div>
    </nav>

    <div class="confirmation-container">
        <h1>Order Confirmation</h1>
        <p>Your order has been placed successfully!</p>
        <p>Order ID: <?php echo $order['order_id']; ?></p>
        <p>Order Date: <?php echo $order['order_date']; ?></p>
        <h2>Shipping Information</h2>
        <p>Address: <?php echo $order['shipping_address']; ?></p>
        <p>City: <?php echo $order['city']; ?></p>
        <p>Postal Code: <?php echo $order['postal_code']; ?></p>
        <p>Country: <?php echo $order['country']; ?></p>
        <p>Phone Number: <?php echo $order['phone_number']; ?></p>
    </div>

</body>
</html>
