<?php
session_start();
if (isset($_SESSION["role"])) {
    include "config/db.php";
    include "controllers/Task/taskCtrls.php";

    if (!isset($_GET["id"])) {
        header("Location: my-tasks.php");
        exit();
    }

    $taskId = $_GET["id"]; 
    $task = get_specifc_task($conn, $taskId);

    if ($task == 0) {
        header("Location: my-tasks.php?error=" . urlencode("Task not found!"));
        exit();
    }

    $statusOptions = ['pending', 'in_progress', 'completed'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Task</title>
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
  <?php include "./includes/employer-menu.php"; ?>

  <div class="main-content">
    <!-- Page Header -->
    <div class="page-header mb-4">
      <h1 class="page-title">Edit Task</h1>
      <p class="page-subtitle text-muted">Update the details of this task</p>
    </div>

    <!-- Alerts -->
    <?php if(isset($_GET['error'])): ?>
      <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($_GET['error']); ?>
      </div>
    <?php endif; ?>

    <?php if(isset($_GET["success"])): ?>
      <div class="alert alert-success" role="alert">
        <?= htmlspecialchars($_GET['success']); ?>
      </div>
    <?php endif; ?>

    <!-- Edit Form -->
    <form method="POST" action="app/UpdateTaskStatus.php">
      <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input 
          type="text" 
          name="title" 
          class="form-control" 
          id="title" 
          value="<?= htmlspecialchars($task["title"]); ?>" 
          disabled 
        >
      </div>

      <div class="form-floating mb-3">
        <textarea 
          name="description" 
          class="form-control" 
          id="description" 
          style="height: 100px" 
          disabled
        ><?= htmlspecialchars($task["description"]); ?></textarea>
        <label for="description">Description</label>
      </div>

      <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" class="form-select" id="status">
          <?php foreach ($statusOptions as $status): ?>
            <option 
              value="<?= $status; ?>" 
              <?= $status == $task['status'] ? 'selected' : ''; ?>
            >
              <?= ucfirst(str_replace('_', ' ', $status)); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <input type="hidden" name="id" value="<?= htmlspecialchars($taskId); ?>">
                                <div class="d-flex justify-content-start">
  <button class="btn text-white d-flex align-items-center gap-2" type="submit" style="background-color: #151a2d;">
    <span class="material-symbols-rounded">
      save
    </span>
    Save changes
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
    header("Location: login.php?error=" . urlencode($error));
    exit();
}
?>
