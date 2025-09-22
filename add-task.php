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
  <title>Add Task</title>
     <!-- CSS -->
<link rel="stylesheet" href="./css/base.style.css" />
<link rel="stylesheet" href="./css/sidebar.style.css" />
<link rel="stylesheet" href="./css/layout.style.css" />
<link rel="stylesheet" href="./css/inputs.style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
</head>
<body>
 <div class="wrapper" id="wrapper">
  <?php include "./includes/admin-menu.php" ?>
  <div class="main-content">
    <div class="page-header">
      <h1 class="page-title">Create a New Task</h1>
      <h2 class="page-subtitle">Fill in the details to create a new user task.</h2>
    </div>

    <form method="POST" action="app/addTask.php">
      <?php if(isset($_GET['error'])) { ?>
        <div class="alert alert-danger" role="alert">
          <?= stripslashes($_GET['error']); ?>
        </div>
      <?php } ?>
      <?php if(isset($_GET["success"])) { ?>
        <div class="alert alert-success" role="alert">
          <?= stripslashes($_GET['success']); ?>
        </div>
      <?php } ?>

      <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" class="form-control" id="title" placeholder="Title...">
      </div>

      <div class="form-floating mb-3">
        <textarea name="description" class="form-control" placeholder="Leave a description here" id="description" style="height: 100px"></textarea>
        <label for="description">description</label>
      </div>
      <div class="mb-3">
  <label for="dueDate" class="form-label">Due Date</label>
  <input 
    type="date" 
    class="form-control" 
    id="dueDate" 
    name="due_date" 
    value="<?= htmlspecialchars($task['due_date'] ?? '') ?>"
    required
  >
</div>

      <div class="mb-3">
        <label for="assigned_to" class="form-label">Assigned To</label>
        <select name="assigned_to" class="form-select" id="assigned_to">
          <option selected disabled>Open this select to choose an employee</option>
          <?php foreach($users as $user) { ?>
            <option value="<?= htmlspecialchars($user['id']) ?>">
              <?= htmlspecialchars($user['full_name']) ?>
            </option>
          <?php } ?>
        </select>
      </div>

<div class="d-flex justify-content-end">
  <button class="btn text-white d-flex align-items-center gap-2" type="submit" style="background-color: #151a2d;">
    <span class="material-symbols-rounded">
      add_task
    </span>
    Assign
  </button>
</div>

    </form>
  </div>
</div>
<script src="./js/script.js"></script>
</body>
</html>
<?php 
} else {
    $error = "Please log in first to access this page.";
    header("Location: login.php?error=$error");
    exit();
}
?>
