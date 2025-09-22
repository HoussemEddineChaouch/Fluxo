<?php
session_start();
if (isset($_SESSION["role"])) {
  include "config/db.php";
  include "controllers/User/getUsersCtrls.php";
  $users = get_all_users($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users</title>
  <!-- CSS -->
<link rel="stylesheet" href="./css/base.style.css" />
<link rel="stylesheet" href="./css/sidebar.style.css" />
<link rel="stylesheet" href="./css/layout.style.css" />
<link rel="stylesheet" href="./css/table.style.css" />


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
      <?php if (isset($_GET['success'])): ?>
  <div class="alert alert-success" role="alert">
    <?= htmlspecialchars($_GET['success']); ?>
  </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
  <div class="alert alert-danger" role="alert">
    <?= htmlspecialchars($_GET['error']); ?>
  </div>
<?php endif; ?>
    <div class="flex-page-header d-flex justify-content-between align-items-center">
      <div class="page-header">
        <h1 class="page-title">Manage Users</h1>
        <h2 class="page-subtitle text-muted">View, edit, and organize your user accounts</h2>
      </div>
      <a type="button" href="./add-user.php" class="btn text-white d-flex gap-2" style="background-color: #151a2d ;"> 
        <span class="material-symbols-rounded">
person_add
</span> Add user</a>
    </div>

    <section class="mt-4">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th scope="col">#</th>
              <th scope="col">Fullname</th>
              <th scope="col">Username</th>
              <th scope="col">Role</th>
              <th scope="col">Join at</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
          <?php
          if ($users === 0) {
              echo '<tr><td colspan="6" class="text-center">No users found.</td></tr>';
          } else {
              $counter = 1;
              foreach ($users as $user) {
                  echo '<tr>';
                  echo '<th scope="row">' . $counter++ . '</th>';
                  echo '<td>' . htmlspecialchars($user['full_name']) . '</td>';
                  echo '<td>' . htmlspecialchars($user['username']) . '</td>';
                  echo '<td>' . htmlspecialchars($user['role']) . '</td>';
                  echo '<td>' . htmlspecialchars($user['created_at']) . '</td>';
                  echo '<td>
                          <a href="edit-user.php?id=' . $user['id'] . '" class="btn btn-primary btn-sm">Edit</a>
                          <button type="button" class="btn btn-danger btn-sm" onclick="openDeleteModal(' . $user['id'] . ')">Delete</button>
                        </td>';
                  echo '</tr>';
              }
          }
          ?>
          </tbody>
        </table>
    </section>
  </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="deleteModalLabel">Confirm Delete</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this user? This action cannot be undone.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a id="confirmDeleteBtn" href="#" class="btn btn-danger">Delete</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function openDeleteModal(userId) {
    document.getElementById("confirmDeleteBtn").href = "app/deleteUser.php?id=" + userId;
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
  }
</script>

<script src="./js/script.js"></script>
</body>
</html>
<?php } else {
    $error = " Please log in first to access this page.";
    header("Location: login.php?error=$error");
    exit();
}
?>
