<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../loginpage/login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID

   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="../homepage/About_Us.css">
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

    <!-- Main Content -->
    <main>
        <section class="about-us">
            <h1>About Us</h1>
            <p>Welcome!</p>
            <p>At HempBag, we are passionate about sustainable living and promoting eco-friendly alternatives. Our hemp bags are crafted with care, combining functionality, durability, and style while respecting the environment.</p>
            <h2>Our Mission</h2>
            <p>To offer high-quality, environmentally friendly hemp bags that inspire conscious consumerism and reduce the impact on our planet.</p>
            <h2>Our Vision</h2>
            <p>We envision a future where sustainability is a way of life, and our hemp bags play a small but significant role in achieving that goal.</p>
            <h2>Why Choose Hemp?</h2>
            <ul>
                <li><strong>Eco-Friendly:</strong> Hemp is one of the most sustainable materials, requiring minimal water and no pesticides to grow.</li>
                <li><strong>Durable:</strong> Hemp fibers are incredibly strong, ensuring our bags last for years.</li>
                <li><strong>Stylish:</strong> Our designs combine modern aesthetics with functionality to suit every occasion.</li>
            </ul>
            <h2>Contact Us</h2>
            <p>Have questions or feedback? We'd love to hear from you!</p>
            <p><strong>Email:</strong> hempbag@bagshop.com</p>
            <p><strong>Phone:</strong> +977 9840000000</p>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 BagShop. All rights reserved.</p>
    </footer>
</body>
</html
