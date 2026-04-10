<?php 
session_start(); // Start the session at the beginning of the script

include 'connect.php';
if (isset($_POST['register'])) {
    $firstName = $_POST['fname'];
    $lastName = $_POST['lname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $warning_msg = array();

    // Hash the password using MD5
    $hashedPassword = md5($password);
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($checkEmail);
    if ($result->num_rows > 0) {
        echo "<script>alert('Email Address Already Exists!');</script>";
    } else {
        // Insert query without the user column
        $insertQuery = "INSERT INTO users (fname, lname, email, password)
                        VALUES ('$firstName', '$lastName', '$email', '$hashedPassword')";
        if ($conn->query($insertQuery) === TRUE) {
            echo "<script>alert('Registration successful!'); window.location.href = 'login.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register || Hemp bag</title>
  <link rel="stylesheet" href="login.css">
  <script>
    // JavaScript function for client-side validation
    function validateForm() {
      const fname = document.getElementById("fname").value;
      const lname = document.getElementById("lname").value;
      const email = document.getElementById("email").value;
      const password = document.getElementById("password").value;
      const namePattern = /^[a-zA-Z-' ]+$/;
      const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

      // Validate first name
      if (!namePattern.test(fname)) {
        alert("First name can only contain letters and whitespace.");
        return false;
      }

      // Validate last name
      if (!namePattern.test(lname)) {
        alert("Last name can only contain letters and whitespace.");
        return false;
      }

      // Validate email
      if (!emailPattern.test(email)) {
        alert("Invalid email format.");
        return false;
      }

      // Validate password length
      if (password.length < 8) {
        alert("Password must be at least 8 characters long.");
        return false;
      }

      return true; // Submit the form if everything is valid
    }
  </script>
</head>
<body>
  <div class="wrapper">
    <form action="register.php" method="POST" onsubmit="return validateForm()">
      <h2>Register</h2>

      <?php
      // Display error message if there's any
      if (!empty($error_message)) {
          echo "<p style='color:red;'>$error_message</p>";
      }
      ?>

      <div class="input-field">
        <input type="text" name="fname" id="fname" required>
        <label for="fname">Enter your first name</label>
      </div>

      <div class="input-field">
        <input type="text" name="lname" id="lname" required>
        <label for="lname">Enter your last name</label>
      </div>

      <div class="input-field">
        <input type="email" name="email" id="email" required>
        <label for="email">Enter your email</label>
      </div>

      <div class="input-field">
        <input type="password" name="password" id="password" required>
        <label for="password">Enter your password</label>
      </div>

      <button type="submit" name="register">Register</button>
    </form>
  </div>
</body>
</html>
