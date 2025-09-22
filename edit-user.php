<?php
session_start();
if (isset($_SESSION["role"]) && isset($_SESSION["role"])) {
  include "config/db.php";
  include "controllers/User/getUsersCtrls.php";
  if(!isset($_GET["id"])) {
    header("Location : user.php");
    exit();
  }
  $user = get_user_byId($conn , $_GET["id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update user</title>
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
    <h1 class="page-title">Update User Information</h1>
    <h2 class="page-subtitle text-muted">Modify the details of the selected user account</h2>
</div>
  
  <?php if($user == 0): ?>
    <div class="alert alert-danger" role="alert">
        User not found!
    </div>
    <?php else: ?>
<form method="POST" action="./app/updateUser.php">
    <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']); ?>">

    <?php if(isset($_GET['error'])): ?>
       <div class="alert alert-danger" role="alert">
                 <?php echo htmlspecialchars($_GET['error']) ?>
       </div>
    <?php endif; ?>

    <?php if(isset($_GET["success"])): ?>
       <div class="alert alert-success" role="alert">
          <?php echo htmlspecialchars($_GET['success']) ?>
       </div>
    <?php endif; ?>

   <div class="mb-3">
    <label for="fullname" class="form-label">Full Name</label>
<input type="text" name="full_name" class="form-control" id="fullname" 
       value="<?= htmlspecialchars($user['full_name']); ?>" required>
  </div>

   <div class="mb-3">
    <label for="username" class="form-label">Username</label>
    <input type="text" name="username" class="form-control" id="username" value="<?= htmlspecialchars($user['username']); ?>" required>
  </div>

   <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="password" placeholder="Leave blank to keep current password">
  </div>

  <div class="mb-3">
    <label for="role" class="form-label">Role</label>
    <select name="role" class="form-select" id="role" required>
      <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
      <option value="employee" <?= $user['role'] === 'employee' ? 'selected' : ''; ?>>Employee</option>
    </select>
  </div>

                            <div class="d-flex justify-content-start">
  <button class="btn text-white d-flex align-items-center gap-2" type="submit" style="background-color: #151a2d;">
    <span class="material-symbols-rounded">
      save
    </span>
    Save changes
  </button>
</div>
</form>

  <?php endif; ?>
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