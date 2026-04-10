<?php
session_start();
include('../loginpage/connect.php'); // Include your database connection file

// Fetch all non-confirmed orders with associated details including products and images
$sql = "SELECT 
            o.id AS order_id, 
            o.user_id, 
            o.address AS billing_address, 
            o.phone AS billing_phone, 
            o.payment_method, 
            o.order_date,
            o.status,  -- Ensure to include status
            s.shipping_address, 
            s.city, 
            s.postal_code, 
            s.country, 
            s.phone_number AS shipping_phone, 
            s.shipping_status,
            p.name AS product_name,
            p.image AS product_image,
            oi.quantity AS product_quantity
        FROM orders o
        LEFT JOIN shipping s ON o.id = s.order_id
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE o.status != 'confirmed'
        ORDER BY o.order_date DESC";

$result = $conn->query($sql);

$orders = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Admin/vieworder.css">
    <link rel="icon" type="image/jpg/png" href="../homepage/image/logo.jpg">
    <title>HempBag - View Orders</title>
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
                    <h1>View Orders</h1>
                </div>
            </div>

            <!-- Orders Section -->
            <div class="orders-section">
                <h2>All Orders</h2>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <div class="order-container">
                            <!-- Order Details -->
                            <div class="order-details">
                                <p><strong>Order ID:</strong> <?php echo $order['order_id']; ?></p>
                                <p><strong>Billing Address:</strong> <?php echo htmlspecialchars($order['billing_address']); ?></p>
                                <p><strong>Billing Phone:</strong> <?php echo htmlspecialchars($order['billing_phone']); ?></p>
                                <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                                <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
                                <p><strong>Order Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
                                <p><strong>Shipping Address:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                                <p><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                                <p><strong>Postal Code:</strong> <?php echo htmlspecialchars($order['postal_code']); ?></p>
                                <p><strong>Country:</strong> <?php echo htmlspecialchars($order['country']); ?></p>
                                <p><strong>Shipping Phone:</strong> <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                                <p><strong>Shipping Status:</strong> <?php echo htmlspecialchars($order['shipping_status']); ?></p>
                            </div>

                            <!-- Separator Line -->
                            <hr class="separator">

                            <!-- Product Details -->
                            <div class="product-details">
                                <h3>Product: <?php echo htmlspecialchars($order['product_name']); ?></h3>
                                <div class="product-info">
                                    <img src='../admin/uploads/<?php echo htmlspecialchars($order['product_image']); ?>' alt='<?php echo htmlspecialchars($order['product_name']); ?>' width='100'>
                                    <p><strong>Quantity:</strong> <?php echo $order['product_quantity']; ?></p>
                                </div>
                            </div>

                            <!-- Separator Line -->
                            <hr class="separator">

                            <!-- Action Buttons -->
                            <div class="order-actions">
                                <a href="confirm.php?id=<?php echo $order['order_id']; ?>" class="btn-update">Confirm Order</a> | 
                                <a href="delete-order.php?id=<?php echo $order['order_id']; ?>" 
                                   class="btn-delete" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No orders found.</p>
                <?php endif; ?>
            </div>
        </main>
    </section>
</body>
</html>
