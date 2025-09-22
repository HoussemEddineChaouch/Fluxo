<?php
session_start();
if (isset($_SESSION["role"])) {
  
    // - include files
    include "config/db.php";
    include "controllers/User/getUsersCtrls.php";
    include "controllers/Task/taskCtrls.php";
  
    // - redirect if no task ID provided
    if (!isset($_GET["id"])) {
        header("Location: task.php");
        exit();
    }
  
    $taskId = $_GET["id"]; 
    $taskResult = get_task_by_id($conn, $taskId);
  
    // - redirect if task not found
    if (!$taskResult["success"]) {
        header("Location: task.php?error=" . urlencode($taskResult["message"]));
        exit();
    }
  
    $task = $taskResult["data"];
    $users = get_all_users($conn);
  
    $statusOptions = ['pending', 'in_progress', 'completed'];
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
  <?php include "./includes/admin-menu.php"; ?>
  <div class="main-content">
    <div class="page-header">
      <h1 class="page-title">Edit Task</h1>
      <h2 class="page-subtitle">Update the details of this task.</h2>
    </div>

    <form method="POST" action="app/updateTask.php">
      <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger" role="alert">
          <?= stripslashes($_GET['error']); ?>
        </div>
      <?php endif; ?>

      <?php if(isset($_GET["success"])): ?>
        <div class="alert alert-success" role="alert">
          <?= stripslashes($_GET['success']); ?>
        </div>
      <?php endif; ?>

      <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" class="form-control" id="title" placeholder="Title..." value="<?= htmlspecialchars($task["title"]); ?>">
      </div>

      <div class="form-floating mb-3">
        <textarea name="description" class="form-control" id="description" style="height: 100px"><?= htmlspecialchars($task["description"]); ?></textarea>
        <label for="description">Description</label>
      </div>

      <div class="mb-3">
        <label for="assigned_to" class="form-label">Assigned To</label>
        <select name="assigned_to" class="form-select" id="assigned_to">
            <?php foreach($users as $user): ?>
                <option value="<?= htmlspecialchars($user['id']); ?>" <?= $user['id'] == $task['assigned_to'] ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($user['full_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
      </div>
  
           <div class="mb-3">
  <label for="dueDate" class="form-label">Due Date</label>
  <input 
    type="date" 
    class="form-control" 
    id="dueDate" 
    name="due_date" 
    value="<?= isset($task['due_date']) ? htmlspecialchars(date('Y-m-d', strtotime($task['due_date']))) : '' ?>" 
    required
  >
</div>

      <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" class="form-select" id="status">
            <?php foreach ($statusOptions as $status): ?>
                <option value="<?= $status; ?>" <?= $status == $task['status'] ? 'selected' : ''; ?>>
                    <?= str_replace('_', ' ', $status); ?>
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
