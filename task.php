<?php
session_start();
if (isset($_SESSION["role"])) {
    include "config/db.php";
    include "controllers/Task/taskCtrls.php";
    include "util/strToBadge.php";

    $today = date('Y-m-d'); // current date
    $filter = $_GET['filter'] ?? 'all';

    switch ($filter) {
        case 'today':
            $result = get_tasks_due_today($conn);
            $tasks = $result['success'] ? $result['tasks'] : [];
            break;
        case 'week':
            $result = get_tasks_due_this_week($conn);
            $tasks = $result['success'] ? $result['tasks'] : [];
            break;
        case 'overdue':
            $result = get_tasks_overdue($conn);
            $tasks = $result['success'] ? $result['tasks'] : [];
            break;
        default:
            $tasks = get_all_tasks($conn);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Tasks</title>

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
  <?php include "./includes/admin-menu.php"; ?>

  <div class="main-content">
    <?php if (isset($_GET['success'])): ?>
      <div class="alert alert-success"><?= htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-2">
      <div class="page-header">
        <h1 class="page-title">Manage Tasks</h1>
        <h2 class="page-subtitle text-muted">View, edit, and organize employee tasks</h2>
      </div>
      <a href="./add-task.php" class="btn btn-success d-flex gap-2" style="background-color: #151a2d ;">
                <span class="material-symbols-rounded">
assignment_add
</span>
Assign a New Task

      </a>
    </div>

    <!-- Filters -->
    <section class="mt-4">
      <div class="mb-4 d-flex flex-row justify-content-between">
        <h2 class="fs-5">Filter tasks</h2>
        <div>
          <a href="?filter=today" class="btn btn-warning <?= $filter==='today'?'active':'' ?>">Due Today</a>
          <a href="?filter=week" class="btn btn-secondary <?= $filter==='week'?'active':'' ?>">Due This Week</a>
          <a href="?filter=overdue" class="btn btn-danger <?= $filter==='overdue'?'active':'' ?>">Overdue</a>
          <a href="?filter=all"  class="btn btn-outline-dark <?= $filter==='all'?'active':'' ?>">All</a>
        </div>
      </div>

      <!-- Task Table -->
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Title</th>
            <th >Description</th>
            <th>Assigned to</th>
            <th>Status</th>
            <th>Due Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if (!$tasks || count($tasks) === 0) {
            echo '<tr><td colspan="7" class="text-center">No tasks found.</td></tr>';
        } else {
            $counter = 1;
            foreach ($tasks as $task) {
                $due_date = isset($task['due_date']) ? date('Y-m-d', strtotime($task['due_date'])) : null;
                $status   = $task['status'] ?? 'Pending';
            
                echo '<tr>';
                echo '<th>' . $counter++ . '</th>';
                echo '<td>' . htmlspecialchars($task['title']) . '</td>';
                echo '<td>' . htmlspecialchars($task['description']) . '</td>';
                echo '<td>' . htmlspecialchars($task['assigned_user'] ?? '-') . '</td>'; 
                echo '<td>' . str_to_badge(htmlspecialchars($status)) . '</td>';
                echo '<td>' . htmlspecialchars($task['due_date'] ?? '-') . '</td>';
                echo '<td>
                        <a href="edit-task.php?id=' . $task['id'] . '" class="btn btn-primary btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm" onclick="openDeleteModal(' . $task['id'] . ')">Delete</button>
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

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">Are you sure you want to delete this task?</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a id="confirmDeleteBtn" href="#" class="btn btn-danger">Delete</a>
      </div>
    </div>
  </div>
</div>
  <script src="js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openDeleteModal(taskId) {
    document.getElementById("confirmDeleteBtn").href = "app/deletetask.php?id=" + taskId;
    var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>
</body>
</html>
<?php
} else {
    header("Location: login.php?error=" . urlencode("Please log in first."));
    exit();
}
?>
