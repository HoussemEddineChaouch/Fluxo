<?php
session_start();
if (!isset($_SESSION["role"]) || !isset($_SESSION["id"])) {
    header("Location: login.php?error=" . urlencode("Please log in first."));
    exit();
}

include "config/db.php";
include "controllers/Task/taskCtrls.php";
include "util/strToBadge.php";

$userId = $_SESSION["id"];
$today = date('Y-m-d');

// detect filter
$filter = $_GET['filter'] ?? 'all';

// fetch tasks based on filter
switch ($filter) {
    case 'today':
        $tasks = get_my_tasks_due_today($conn, $userId);
        break;
    case 'week':
        $tasks = get_my_tasks_due_this_week($conn, $userId);
        break;
    case 'overdue':
        $tasks = get_my_tasks_overdue($conn, $userId);
        break;
    default:
        $tasks = get_my_tasks($conn, $userId);
        break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Tasks</title>
  
  <!-- CSS -->
<link rel="stylesheet" href="./css/base.style.css" />
<link rel="stylesheet" href="./css/sidebar.style.css" />
<link rel="stylesheet" href="./css/layout.style.css" />
<link rel="stylesheet" href="./css/table.style.css" />


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
</head>
<body>
<div class="wrapper" id="wrapper">
  <?php include "./includes/employer-menu.php"; ?>

  <div class="main-content">
    <!-- Alerts -->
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

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="page-header">
        <h1 class="page-title">My Tasks</h1>
        <p class="page-subtitle text-muted">Keep track of your assigned tasks and manage them efficiently</p>
      </div>
    </div>

    <!-- Filters -->
    <section class="mt-4">
      <div class="mb-4 d-flex flex-row justify-content-between">
        <h2 class="fs-5">Filter tasks</h2>
        <div>
          <a href="?filter=today" class="btn btn-warning <?= $filter === 'today' ? 'active' : '' ?>">Due Today</a>
          <a href="?filter=week" class="btn btn-secondary <?= $filter === 'week' ? 'active' : '' ?>">Due This Week</a>
          <a href="?filter=overdue" class="btn btn-danger <?= $filter === 'overdue' ? 'active' : '' ?>">Overdue</a>
          <a href="?filter=all" class="btn btn-outline-dark <?= $filter === 'all' ? 'active' : '' ?>">All</a>
        </div>
      </div>

      <!-- Tasks Table -->
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th scope="col">#</th>
            <th scope="col">Title</th>
            <th scope="col">Description</th>
            <th scope="col">Status</th>
            <th scope="col">Due Date</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (empty($tasks)) {
              echo '<tr><td colspan="6" class="text-center">No tasks found.</td></tr>';
          } else {
              $counter = 1;
              foreach ($tasks as $task) {
                  $due_date_only = date('Y-m-d', strtotime($task['due_date']));

                  // Action buttons / badges
                  if ($due_date_only < $today) {
                      $action = '<span class="badge bg-danger">Overdue</span>';
                  } elseif ($due_date_only === $today) {
                      $action = '<span class="badge bg-warning text-dark">Due Today</span>';
                  } else {
                      $action = '<a href="edit-my-task.php?id=' . $task['id'] . '" class="btn btn-primary btn-sm">Edit</a>';
                  }

                  // Row highlight
                  $row_class = ($due_date_only < $today) ? 'overdue-row' : (($due_date_only === $today) ? 'warning-row' : '');

                  echo '<tr>';
                  echo '<th scope="row">' . $counter++ . '</th>';
                  echo '<td>' . htmlspecialchars($task['title']) . '</td>';
                  echo '<td>' . htmlspecialchars($task['description']) . '</td>';
                  echo '<td>' . str_to_badge(htmlspecialchars($task['status'])) . '</td>';
                  echo '<td>' . htmlspecialchars($task['due_date']) . '</td>';
                  echo '<td>' . $action . '</td>';
                  echo '</tr>';
              }
          }
          ?>
        </tbody>
      </table>
    </section>
  </div>
</div>

<script src="js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
