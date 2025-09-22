<?php
session_start();
if (isset($_SESSION["role"]) && isset($_SESSION["role"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Fluxo</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  <link rel="stylesheet" href="./css/login.style.css" />
</head>
<body>
  <div class="login_form">
    <!-- Login form container -->
    <form action="app/login.php" method="POST">
      <h3>Login - Fluxo</h3>
   <?php if(isset($_GET["error"])): ?>
     <div class="alert alert-danger" role="alert">
      <?php echo htmlspecialchars($_GET["error"]); ?>
    </div>
   <?php endif; ?>
   <?php if(isset($_GET["success"])): ?>
     <div class="alert alert-success" role="alert">
      <?php echo htmlspecialchars($_GET["success"]); ?>
    </div>
   <?php endif; ?>


      <!-- Email input box -->
      <div class="input_box">
        <label  for="username">Username</label>
        <input type="text" name="username" id="username" placeholder="Enter username"  />
      </div>
      <!-- Paswwrod input box -->
      <div class="input_box">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password"  />
      </div>
       <!-- Login button -->
      <button type="submit">Log In</button>
      <p class="sign_up">Don't have an account? <a href="#">Sign up</a></p>
    </form>
  </div>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
</body>
</html>