<?php
session_start();
if (isset($_SESSION["role"]) && isset($_SESSION["id"])) {
  include "config/db.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add user</title>
     <!-- CSS -->
<link rel="stylesheet" href="./css/base.style.css" />
<link rel="stylesheet" href="./css/sidebar.style.css" />
<link rel="stylesheet" href="./css/layout.style.css" />
<link rel="stylesheet" href="./css/inputs.style.css" />
      <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  <link
    rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0"
  />
</head>
<body>
 <div class="wrapper" id="wrapper">
  <?php include "./includes/admin-menu.php" ?>
  <div class="main-content">
    
  <div class="page-header">
  <h1 class="page-title">Add a New User</h1>
  <h2 class="page-subtitle">Fill in the details to create a new user account.</h2>
</div>
  <form method="POST" action="app/addUser.php">
    <?php if(isset($_GET['error'])) {?>
       <div class="alert alert-danger" role="alert">
         <?php echo stripcslashes($_GET['error']); ?>
       </div>
      <?php  }?>
    <?php if(isset($_GET["success"])) {?>
       <div class="alert alert-success" role="alert">
         <?php echo stripcslashes($_GET['success']); ?>
       </div>
      <?php  }?>
   <div class="mb-3">
    <label for="fullname" class="form-label">Full Name</label>
    <input type="text" name="full_name" class="form-control" id="fullname">
  </div>
   <div class="mb-3">
    <label for="username" class="form-label">User name</label>
    <input type="text" name="username" class="form-control" id="username">
  </div>
   <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="text" name="password" class="form-control" id="password">
  </div>
  <div class="mb-3">
  <label for="role" class="form-label">Role</label>
  <select name="role" class="form-select" aria-label="Default select example" id="role">
  <option selected>Open this select a role</option>
  <option value="admin">Admin</option>
  <option value="employee">Employee</option>
</select>
</div>
<div class="d-flex justify-content-end">
  <button class="btn text-white d-flex align-items-center gap-2" type="submit" style="background-color: #151a2d;">
    <span class="material-symbols-rounded">
      person_add
    </span>
    Add
  </button>
</div>

  </form>
  </div>
</div>
  <script src="./js/script.js"></script>
</body>
</html>
<?php } else {
    $error = " Please log in first to access this page.";
    header("Location: login.php?error=$error");
    exit();
}
?>