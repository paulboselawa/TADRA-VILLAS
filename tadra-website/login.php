<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="login2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
       <div class="login_container">
          <div class="login_title">
            <span>Login</span>
          </div>

          <?php
          if (isset($_SESSION['login_error'])) {
              echo '<div class="error-message">' . htmlspecialchars($_SESSION['login_error']) . '</div>';
              unset($_SESSION['login_error']);
          }
          ?>

          <form action="process_login.php" method="post">
            <div class="input_wrapper">
                <input type="text" id="user" name="username" class="input_field" required>
                <label for="user" class="label">Username</label>
                <i class="fa-regular fa-user icon"></i>
            </div>

            <div class="input_wrapper">
                <input type="password" id="pass" name="password" class="input_field" required>
                <label for="pass" class="label">Password</label>
                <i class="fa-solid fa-lock icon"></i>
            </div>
    
            <div class="remember_forgot">
                <div>
                    <input type="checkbox" id="remember_me" name="remember_me">
                    <label for="remember_me">Remember Me</label>
                </div>
                <div class="forgot">
                    <a href="#">Forgot Password?</a>
                </div>
            </div>

            <div class="input_wrapper">
                <input type="submit" class="input-submit" value="Login">
            </div>
          </form>

          <div class="signup">
            <span>Don't have an account? <a href="signup.php">Sign Up</a></span>
          </div>
       </div>
    </div>
    
</body>
</html>