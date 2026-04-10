<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../loginpage/login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID

// Handle cancel order request
if (isset($_POST['cancel_order'])) {
    $order_item_id = $_POST['order_item_id']; // Get the order item ID

    // Check if order_item_id is provided
    if (empty($order_item_id)) {
        echo "<script>alert('No order item selected for cancellation.');</script>";
        exit();
    }

    // Fetch the product_id, quantity, and order status from order_items
    $fetchOrderSql = "SELECT oi.product_id, oi.quantity, o.status, s.shipping_status 
                      FROM order_items oi 
                      JOIN orders o ON oi.order_id = o.id 
                      LEFT JOIN shipping s ON o.id = s.order_id 
                      WHERE oi.id = '$order_item_id'";
    $orderResult = $conn->query($fetchOrderSql);

    // Check for any query error
    if (!$orderResult) {
        die("Error executing fetch query: " . $conn->error);
    }

    if ($orderResult && $orderResult->num_rows > 0) {
        $orderData = $orderResult->fetch_assoc();
        $product_id = $orderData['product_id'];
        $quantity = $orderData['quantity'];
        $order_status = $orderData['status'];
        $shipping_status = $orderData['shipping_status'];

        // Check if the order is confirmed or shipped
        if ($order_status == 'confirmed' || $shipping_status == 'Shipped') {
            echo "<script>alert('This order cannot be canceled as it is already confirmed or shipped.');</script>";
        } else {
            // Update the product quantity in the products table
            $updateProductSql = "UPDATE products SET quantity = quantity + '$quantity' WHERE id = '$product_id'";
            if ($conn->query($updateProductSql) === TRUE) {

                // Update shipping status (if applicable)
                $updateShippingStatusSql = "UPDATE shipping SET shipping_status = 'canceled' 
                                            WHERE order_id = (SELECT order_id FROM order_items WHERE id = '$order_item_id') 
                                            AND shipping_status = 'Pending'";
                if ($conn->query($updateShippingStatusSql) === TRUE) {
                    // Optionally, delete the canceled order item
                    $deleteOrderItemSql = "DELETE FROM order_items WHERE id = '$order_item_id'";
                    if ($conn->query($deleteOrderItemSql) === TRUE) {
                        echo "<script>alert('Order has been canceled successfully.');</script>";
                    } else {
                        echo "<script>alert('Error deleting order item: " . $conn->error . "');</script>";
                    }
                } else {
                    echo "<script>alert('Error updating shipping status: " . $conn->error . "');</script>";
                }

            } else {
                echo "<script>alert('Error updating product quantity: " . $conn->error . "');</script>";
            }
        }
    } else {
        echo "<script>alert('Order item not found.');</script>";
    }
}

// Fetch orders for the logged-in user
$orderSql = "SELECT oi.id as order_item_id, p.name, oi.quantity, oi.price, o.order_date, s.shipping_status, p.image, o.status
             FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             JOIN products p ON oi.product_id = p.id 
             LEFT JOIN shipping s ON o.id = s.order_id
             WHERE o.user_id = '$user_id'";

$orderResult = $conn->query($orderSql);
$orders = [];

if ($orderResult && $orderResult->num_rows > 0) {
    while ($row = $orderResult->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Orders - BagShop</title>
    <link rel="stylesheet" href="../homepage/order.css">
</head>
<body>
    <!-- Header / Navbar -->
    <header>
        <nav class="navbar">
            <div class="navdiv">
                <div class="logo">
                    <a href="home.php">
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
    </header>

    <!-- Main Section - View Orders -->
    <main>
        <section class="orders">
            <h2>Your Orders</h2>
            
            <?php if (empty($orders)): ?>
                <p>No orders found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Order Item ID</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Order Status</th>
                            <th>Shipping Status</th>
                            <th>Order Date</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo $order['order_item_id']; ?></td>
                                <td><?php echo $order['name']; ?></td>
                                <td><?php echo $order['quantity']; ?></td>
                                <td>NPR <?php echo $order['price']; ?></td>
                                <td><?php echo $order['status']; ?></td>
                                <td><?php echo $order['shipping_status']; ?></td>
                                <td><?php echo date('Y-m-d', strtotime($order['order_date'])); ?></td>
                                <td>
                                    <img src="../admin/uploads/<?php echo $order['image']; ?>" alt="<?php echo $order['name']; ?>" width="100" height="100">
                                </td>
                                <td>
                                    <?php if ($order['status'] != 'confirmed' && $order['shipping_status'] != 'Shipped'): ?>
                                        <form method="post" action="">
                                            <input type="hidden" name="order_item_id" value="<?php echo $order['order_item_id']; ?>">
                                            <button type="submit" name="cancel_order" class="cancel-btn">Cancel</button>
                                        </form>
                                    <?php else: ?>
                                        <p>Cannot be canceled</p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 BagShop. All rights reserved.</p>
    </footer>

    <!-- Cancel Button CSS -->
    <style>
        /* Cancel Button */
        .cancel-btn {
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }

        .cancel-btn:hover {
            background-color: #ff1a1a;
        }
    </style>
</body>
</html>
