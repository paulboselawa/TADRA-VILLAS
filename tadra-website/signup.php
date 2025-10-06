<?php
// Start session if needed
session_start();

// Check for error/success messages
$error_message = '';
$success_message = '';

if (isset($_GET['error'])) {
    if ($_GET['error'] === 'nomatch') {
        $error_message = 'Passwords do not match.';
    } else {
        $error_message = 'Signup failed. Please try again.';
    }
}
if (isset($_GET['signup']) && $_GET['signup'] === 'success') {
    $success_message = 'Signup successful! You can now login.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup Form</title>
  <link rel="stylesheet" href="login2.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <div class="login_container">
      <div class="login_title">
        <span>Sign Up</span>
      </div>

      <?php if ($error_message): ?>
        <div style="color: red; margin-bottom: 15px; text-align: center;"><?php echo htmlspecialchars($error_message); ?></div>
      <?php endif; ?>
      
      <?php if ($success_message): ?>
        <div style="color: green; margin-bottom: 15px; text-align: center;"><?php echo htmlspecialchars($success_message); ?></div>
      <?php endif; ?>
     
      <form action="process_signup.php" method="POST">
        <!-- Full Name -->
        <div class="input_wrapper">
          <input type="text" id="fullname" name="fullname" class="input_field" required>
          <label for="fullname" class="label">Full Name</label>
          <i class="fa-regular fa-user icon"></i>
        </div>

        <!-- Email -->
        <div class="input_wrapper">
          <input type="email" id="email" name="email" class="input_field" required>
          <label for="email" class="label">Email</label>
          <i class="fa-regular fa-envelope icon"></i>
        </div>

        <!-- Username -->
        <div class="input_wrapper">
          <input type="text" id="username" name="username" class="input_field" required>
          <label for="username" class="label">Username</label>
          <i class="fa-solid fa-user-tag icon"></i>
        </div>

        <!-- Password -->
        <div class="input_wrapper">
          <input type="password" id="password" name="password" class="input_field" required>
          <label for="password" class="label">Password</label>
          <i class="fa-solid fa-lock icon"></i>
        </div>

        <!-- Confirm Password -->
        <div class="input_wrapper">
          <input type="password" id="confirm_password" name="confirm_password" class="input_field" required>
          <label for="confirm_password" class="label">Confirm Password</label>
          <i class="fa-solid fa-lock icon"></i>
        </div>

        <!-- Submit -->
        <div class="input_wrapper">
          <input type="submit" class="input-submit" value="Sign Up">
        </div>
      </form>

      <!-- Link back to login -->
      <div class="signup">
        <span>Already have an account? <a href="login.html">Login</a></span>
      </div>
    </div>
  </div>
</body>
</html>