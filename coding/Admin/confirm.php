<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Handle order confirmation
if (isset($_POST['confirm_order'])) {
    $order_id = $_POST['order_id'];
    $status = 'confirmed'; // Update status to "confirmed"

    // Update order status
    $updateOrderSql = "UPDATE orders SET status = '$status' WHERE id = '$order_id'";

    if ($conn->query($updateOrderSql) === TRUE) {
        echo "<script>alert('Order status updated successfully.'); window.location.href = 'vieworder.php';</script>";
    } else {
        echo "<script>alert('Error updating order status: " . $conn->error . "');</script>";
    }
}

// Fetch the specific order details
$order_id = $_GET['id'];
$sql = "SELECT o.*, u.email, s.shipping_address, s.city, s.postal_code, s.country, s.phone_number AS shipping_phone, s.shipping_status, p.name AS product_name, p.image AS product_image, oi.quantity AS product_quantity 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        LEFT JOIN shipping s ON o.id = s.order_id 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        LEFT JOIN products p ON oi.product_id = p.id 
        WHERE o.id = '$order_id'";
$result = $conn->query($sql);
$order = $result->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Admin/Addproduct.css">
    <link rel="stylesheet" href="../Admin/dashboard.css">
    <link rel="icon" type="image/jpg/png" href="../homepage/image/logo.jpg">
    <title>HempBag - Confirm Orders</title>
</head>
<body>
<!-- NAVBAR -->
<nav>
        <a href="dashboard.php" class="brand">
            <p>HempBag</p>
        </a>
        <ul class="nav-menu">
            <li><a href="dashboard.php"><span class="text">Dashboard</span></a></li>
            <li><a href="Addproduct.php"><span class="text">Add Products</span></a></li>
            <li><a href="vieworder.php"><span class="text">View Orders</span></a></li>
            <li><a href="confirmorder.php"><span class="text">Confirmed Orders</span></a></li>
            <li><a href="shippedproduct.php"><span class="text">Shipped Products</span></a></li>
            <li><a href="viewuser.php"><span class="text">View Users</span></a></li>
            
            <li><a href="../homepage/logout.php" class="logout"><span class="text">Logout</span></a></li>
        </ul>
    </nav>
    
    <!-- CONTENT -->
    <section id="content">
        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Confirm Orders</h1>
                </div>
            </div>

            <!-- Order Details -->
            <?php if ($order): ?>
                <div class="order-details">
                    <h2>Order ID: <?php echo $order['id']; ?></h2>
                    <p><strong>User Email:</strong> <?php echo $order['email']; ?></p>
                    <p><strong>Billing Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                    <p><strong>Billing Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                    <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                    <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
                    <p><strong>Shipping Address:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                    <p><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                    <p><strong>Postal Code:</strong> <?php echo htmlspecialchars($order['postal_code']); ?></p>
                    <p><strong>Country:</strong> <?php echo htmlspecialchars($order['country']); ?></p>
                    <p><strong>Shipping Phone:</strong> <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                    <p><strong>Shipping Status:</strong> <?php echo htmlspecialchars($order['shipping_status']); ?></p>

                    <!-- Product Details -->
                    <h3>Product: <?php echo htmlspecialchars($order['product_name']); ?></h3>
                    <div class="product-info">
                        <img src='../admin/uploads/<?php echo htmlspecialchars($order['product_image']); ?>' alt='<?php echo htmlspecialchars($order['product_name']); ?>' width='100'>
                        <p><strong>Quantity:</strong> <?php echo $order['product_quantity']; ?></p>
                    </div>

                    <!-- Confirmation Button -->
                    <form method="post" action="">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <button type="submit" name="confirm_order">Confirm Order</button>
                    </form>
                </div>
            <?php else: ?>
                <p>Order not found.</p>
            <?php endif; ?>
        </main>
    </section>
</body>
</html>
