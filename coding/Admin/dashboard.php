<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Fetch all orders from the database
$sql = "SELECT o.*, u.email, s.shipping_status FROM orders o
        JOIN users u ON o.user_id = u.id
        LEFT JOIN shipping s ON o.id = s.order_id
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);
$orders = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Calculate revenue
$pendingRevenue = 0;
$completedRevenue = 0;

foreach ($orders as $order) {
    $orderId = $order['id'];
    $orderStatus = isset($order['status']) ? $order['status'] : 'pending'; // Assume pending if status not set
    $shippingStatus = isset($order['shipping_status']) ? $order['shipping_status'] : 'pending'; // Assume pending if shipping status not set

    // Fetch order items
    $orderItemsSql = "SELECT * FROM order_items WHERE order_id = '$orderId'";
    $orderItemsResult = $conn->query($orderItemsSql);
    if ($orderItemsResult && $orderItemsResult->num_rows > 0) {
        while ($item = $orderItemsResult->fetch_assoc()) {
            $orderTotal = $item['quantity'] * $item['price'];

            if ($orderStatus == 'completed' || $shippingStatus == 'Shipped') {
                $completedRevenue += $orderTotal;
            } else {
                $pendingRevenue += $orderTotal;
            }
        }
    }
}

// Don't close the connection here
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Admin/Addproduct.css">
    <link rel="stylesheet" href="../Admin/dashboard.css">
    <link rel="icon" type="image/jpg/png" href="../homepage/image/logo.jpg">
    <title>HempBag - Admin Dashboard</title>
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
                    <h1>Admin Dashboard</h1>
                </div>
            </div>

            <!-- Revenue Section -->
            <div class="revenue-section">
                <h2>Revenue Information</h2>
                <div class="revenue-info">
                    <p><strong>Pending Revenue:</strong> NPR <?php echo number_format($pendingRevenue, 2); ?></p>
                    <p><strong>Completed Revenue:</strong> NPR <?php echo number_format($completedRevenue, 2); ?></p>
                </div>
            </div>

            <!-- Orders Section -->
            <div class="orders-section">
                <h2>All Orders</h2>
                <?php if (!empty($orders)): ?>
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>User Email</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>Payment Method</th>
                                <th>Status</th>
                                <th>Shipping Status</th>
                                <th>Order Date</th>
                                <th>Items</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?php echo $order['id']; ?></td>
                                    <td><?php echo $order['email']; ?></td>
                                    <td><?php echo $order['address']; ?></td>
                                    <td><?php echo $order['phone']; ?></td>
                                    <td><?php echo $order['payment_method']; ?></td>
                                    <td><?php echo isset($order['status']) ? $order['status'] : 'N/A'; ?></td>
                                    <td><?php echo isset($order['shipping_status']) ? $order['shipping_status'] : 'N/A'; ?></td>
                                    <td><?php echo $order['order_date']; ?></td>
                                    <td>
                                        <?php
                                        // Fetch order items
                                        $orderItemsSql = "SELECT oi.*, p.name FROM order_items oi
                                                          JOIN products p ON oi.product_id = p.id
                                                          WHERE oi.order_id = '{$order['id']}'";
                                        $orderItemsResult = $conn->query($orderItemsSql);
                                        if ($orderItemsResult && $orderItemsResult->num_rows > 0) {
                                            while ($item = $orderItemsResult->fetch_assoc()) {
                                                echo "{$item['name']} ({$item['quantity']} x NPR {$item['price']})<br>";
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        // Calculate total order value
                                        $orderTotalSql = "SELECT SUM(quantity * price) as total FROM order_items WHERE order_id = '{$order['id']}'";
                                        $orderTotalResult = $conn->query($orderTotalSql);
                                        if ($orderTotalResult) {
                                            $total = $orderTotalResult->fetch_assoc()['total'];
                                            echo "NPR " . number_format($total, 2);
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No orders found.</p>
                <?php endif; ?>
            </div>
        </main>
    </section>
</body>
</html>

<?php
$conn->close(); // Close the connection here after all queries are executed
?>
