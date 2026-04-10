<?php
session_start();
include('../loginpage/connect.php'); // Ensure this path is correct

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php"); // Redirect to login if not logged in
    exit();
}

// Initialize a success message variable
$successMessage = '';
$errorMessage = ''; // Initialize an error message variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $status = $_POST['status'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category']; // Category field

    // Ensure uploads directory exists
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    // Handle file upload
    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);

    // Validate required fields
    if (empty($name) || empty($description) || empty($price) || empty($status) || empty($quantity) || empty($category) || empty($image)) {
        $errorMessage = "All fields are required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $errorMessage = "Price must be a positive number.";
    } elseif (!is_numeric($quantity) || $quantity <= 0) {
        $errorMessage = "Quantity must be a positive number.";
    } else {
        // Prepare SQL statement to insert the new product
        $sql = "INSERT INTO products (name, description, price, image, status, quantity, category) 
                VALUES ('$name', '$description', '$price', '$image', '$status', '$quantity', '$category')";

        if ($conn->query($sql) === TRUE) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $successMessage = "Product added successfully!"; // Set success message
            } else {
                $errorMessage = "Failed to upload image."; // Set error message for image upload
            }
        } else {
            $errorMessage = "Error: " . $conn->error; // Set error message for SQL insertion
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Admin/Addproduct.css">
    <link rel="icon" type="image/jpg/png" href="../homepage/image/logo.jpg">
    <title>HempBag - Add Product</title>
    <script>
        // JavaScript function for client-side validation
        function validateForm() {
            const name = document.getElementsByName("name")[0].value;
            const description = document.getElementsByName("description")[0].value;
            const price = document.getElementsByName("price")[0].value;
            const status = document.getElementsByName("status")[0].value;
            const quantity = document.getElementsByName("quantity")[0].value;
            const category = document.getElementsByName("category")[0].value;
            const image = document.getElementsByName("image")[0].value;

            if (name.trim() === "" || description.trim() === "" || price === "" || status === "" || quantity === "" || category === "" || image === "") {
                alert("All fields are required.");
                return false;
            }

            if (isNaN(price) || price <= 0) {
                alert("Price must be a positive number.");
                return false;
            }

            if (isNaN(quantity) || quantity <= 0) {
                alert("Quantity must be a positive number.");
                return false;
            }

            return true; // Submit the form if everything is valid
        }
    </script>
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
                    <h1>Add Product</h1>
                </div>
            </div>
            <div class="wrapper">
                <form method="post" action="Addproduct.php" enctype="multipart/form-data" onsubmit="return validateForm()">
                    <div class="input-box">
                        <p>Product Name</p>
                        <input type="text" name="name" required>
                    </div>
                    <div class="input-box">
                        <p>Description</p>
                        <textarea name="description" rows="5" cols="50" style="width: 100%; height: 150px;" required></textarea>
                    </div>
                    <div class="input-box">
                        <p>Price</p>
                        <input type="number" name="price" min="1" required>
                    </div>
                    <div class="input-box">
                        <p>Status</p>
                        <select name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="input-box">
                        <p>Quantity</p>
                        <input type="number" name="quantity" min="1" required>
                    </div>

                    <!-- New Category Dropdown -->
                    <div class="input-box">
                        <p>Category</p>
                        <select name="category" required>
                            <option value="" disabled selected>Select Category</option>
                            <option value="Handbags">Handbags</option>
                            <option value="Backpacks">Backpacks</option>
                            <option value="Accessories">Accessories</option>
                        </select>
                    </div>

                    <div class="input-box">
                        <p>Product Image</p>
                        <input type="file" name="image" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn">Add Product</button>
                </form>

                <!-- Success/Error Popup -->
                <?php if (!empty($successMessage)) { ?>
                    <script>
                        alert('<?php echo $successMessage; ?>');
                    </script>
                <?php } ?>
                <?php if (!empty($errorMessage)) { ?>
                    <script>
                        alert('<?php echo $errorMessage; ?>');
                    </script>
                <?php } ?>
            </div>
        </main>
    </section>
</body>
</html>
