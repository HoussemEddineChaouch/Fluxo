<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Notifications</title>

  <!-- CSS -->

    <!-- CSS -->
<link rel="stylesheet" href="./css/base.style.css" />
<link rel="stylesheet" href="./css/sidebar.style.css" />
<link rel="stylesheet" href="./css/layout.style.css" />

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
</head>
<body>
  <div class="wrapper" id="wrapper">

    <!-- Sidebar -->
  <?php
  session_start();
  $user_role = $_SESSION["role"];
if ($user_role === 'admin') {
    include "./includes/admin-menu.php";
} elseif ($user_role === 'employee') {
    include "./includes/employer-menu.php";
} else {
    header("Location: login.php");
    exit();
}
?>


    <!-- Main Content -->
    <div class="main-content p-4">

      <!-- Alerts -->
      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= htmlspecialchars($_GET['success']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>
      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= htmlspecialchars($_GET['error']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <!-- Page Header -->
      <div class="d-flex justify-content-between align-items-center">
        <div class="page-header">
          <h1 class="page-title">Notifications</h1>
          <h2 class="page-subtitle text-muted">View latest notifications list</h2>
        </div>
      </div>

      <!-- New Feature Alert -->
      <section class="mt-4">
        <div class="alert alert-secondary" role="alert">
          <h4 class="alert-heading">New Feature Coming Soon!</h4>
          <p>We're working hard to bring you real-time notifications for your dashboard. Stay tuned!</p>
          <hr>
          <p class="mb-0">This feature will help you stay updated with the latest system activities and tasks.</p>
        </div>
      </section>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="js/script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
