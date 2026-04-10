<?php
include 'connect.php';
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashedPassword = md5($password);

    // Check in users table
    $sql_users = "SELECT * FROM users WHERE email='$email' AND password='$hashedPassword'";
    $result_users = $conn->query($sql_users);

    // Check in admins table if not found in users
    if ($result_users && $result_users->num_rows > 0) {
        $row = $result_users->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['email'] = $row['email'];
        header("Location: ../homepage/home.php");
        exit();
    } else {
        $sql_admins = "SELECT * FROM admins WHERE email='$email' AND password='$hashedPassword'";
        $result_admins = $conn->query($sql_admins);
        
        if ($result_admins && $result_admins->num_rows > 0) {
            $row = $result_admins->fetch_assoc();
            $_SESSION['admin_id'] = $row['id']; // Ensure the admin_id session variable is set
            $_SESSION['email'] = $row['email'];
            header("Location: ../Admin/dashboard.php");
            exit();
        } else {
            echo "<script>alert('Incorrect Email or Password');window.location.href = 'login.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form || Hemp bag</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="wrapper">
    <form action="" method="POST">
      <h2>Login</h2>
      <!-- Display login error if there is one -->
      <?php if (!empty($login_error)): ?>
        <div style="color:red;"><?php echo htmlspecialchars($login_error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>
      <div class="input-field">
        <input type="email" name="email" class="email" id="email" required>
        <label for="email">Enter your email</label>
      </div>
      <div class="input-field">
        <input type="password" name="password" class="password" id="password" required>
        <label for="password">Enter your password</label>
      </div>
      <div class="forget">
        
        <a href="#">Forgot password?</a>
      </div>
      <button type="submit" value="login" name="login">Log In</button>
      <div class="register">
        <p>Don't have an account? <a href="register.php">Register</a></p>
      </div>
    </form>
  </div>
</body>
</html>
