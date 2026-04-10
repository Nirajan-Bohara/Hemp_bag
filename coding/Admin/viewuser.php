<?php
session_start();
include('../loginpage/connect.php'); // Include your database connection file

// Handle user deletion
if (isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];

    // Delete related order items first
    $deleteOrderItemsQuery = "DELETE FROM order_items WHERE order_id IN (SELECT id FROM orders WHERE user_id = '$user_id')";
    if ($conn->query($deleteOrderItemsQuery) === TRUE) {
        // Delete related orders after deleting related order items
        $deleteOrdersQuery = "DELETE FROM orders WHERE user_id = '$user_id'";
        if ($conn->query($deleteOrdersQuery) === TRUE) {
            // Delete user after deleting related orders
            $deleteUserQuery = "DELETE FROM users WHERE id = '$user_id'";
            if ($conn->query($deleteUserQuery) === TRUE) {
                echo "<script>alert('User deleted successfully.'); window.location.href = 'viewuser.php';</script>";
            } else {
                echo "<script>alert('Error deleting user: " . $conn->error . "');</script>";
            }
        } else {
            echo "<script>alert('Error deleting related orders: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Error deleting related order items: " . $conn->error . "');</script>";
    }
}

// Fetch all users from the database
$sql = "SELECT id, fname, lname, email FROM users ORDER BY lname ASC";
$result = $conn->query($sql);
$users = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Admin/viewuser.css">
    <link rel="icon" type="image/jpg/png" href="../homepage/image/logo.jpg">
    <title>HempBag - View Users</title>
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
                    <h1>View Users</h1>
                </div>
            </div>

            <!-- Users Section -->
            <div class="users-section">
                <h2>All Users</h2>
                <?php if (!empty($users)): ?>
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['fname']); ?></td>
                                    <td><?php echo htmlspecialchars($user['lname']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <form method="post" action="">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" name="delete_user" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No users found.</p>
                <?php endif; ?>
            </div>
        </main>
    </section>
</body>
</html>
