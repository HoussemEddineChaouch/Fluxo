<?php
session_start();

// Redirect if not logged in
if(!isset($_SESSION['role']) || !isset($_SESSION['id'])){
    header("Location: login.php?error=" . urlencode("Please log in first"));
    exit();
}

include "config/db.php";
include "./controllers/Dashboard/dashboardCtrls.php";

$user_role = $_SESSION['role'];
$user_id   = $_SESSION['id'];

// Admin Dashboard Data
if($user_role === 'admin') {
    $result = get_dashboard_admin_counts($conn);
    $data   = get_users_chart_data($conn, 7);

    $users_count      = $result['success'] ? $result['data']['total_employees'] : 0;
    $tasks_count      = $result['success'] ? $result['data']['total_tasks'] : 0;
    $pending_count    = $result['success'] ? $result['data']['tasks_pending'] : 0;
    $inprogress_count = $result['success'] ? $result['data']['tasks_in_progress'] : 0;
    $completed_count  = $result['success'] ? $result['data']['tasks_completed'] : 0;
    $Overdue_count    = $result['success'] ? $result['data']['tasks_overdue'] : 0;

    $labels = $data['success'] ? json_encode($data['labels'], JSON_NUMERIC_CHECK) : '[]';
    $counts_chart = $data['success'] ? json_encode($data['counts'], JSON_NUMERIC_CHECK) : '[]';

} 
// Employee Dashboard Data
else {
    $result = get_employee_dashboard_counts($conn, $user_id);
    $weekly = get_employee_weekly_tasks($conn, $user_id);

    $myTasks_count       = $result['success'] ? $result['data']['myTasks_count'] : 0;
    $myCompleted_count   = $result['success'] ? $result['data']['myCompleted_count'] : 0;
    $myPending_count     = $result['success'] ? $result['data']['myPending_count'] : 0;
    $myInprogress_count  = $result['success'] ? $result['data']['myInprogress_count'] : 0;
    $myDueToday_count    = $result['success'] ? $result['data']['myDueToday_count'] : 0;
    $myDueNextWeek_count = $result['success'] ? $result['data']['myDueNextWeek_count'] : 0;
    $myOverdue_count     = $result['success'] ? $result['data']['myOverdue_count'] : 0;

    $chartLabels = $weekly['success'] ? json_encode($weekly['labels'], JSON_NUMERIC_CHECK) : '[]';
    $chartCounts = $weekly['success'] ? json_encode($weekly['counts'], JSON_NUMERIC_CHECK) : '[]';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?php echo ucfirst($user_role); ?> Dashboard</title>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- CSS -->
<link rel="stylesheet" href="./css/base.style.css" />
<link rel="stylesheet" href="./css/sidebar.style.css" />
<link rel="stylesheet" href="./css/layout.style.css" />
<link rel="stylesheet" href="./css/stats.style.css" />
<link rel="stylesheet" href="./css/charts.style.css" />

<link rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
</head>
<body>


<div class="wrapper" id="wrapper">
<?php
if ($user_role === 'admin') {
    include "./includes/admin-menu.php";
} elseif ($user_role === 'employee') {
    include "./includes/employer-menu.php";
} else {
    header("Location: login.php");
    exit();
}
?>

<div class="main-content">
    <div class="page-header mb-4">
        <h1 class="page-title"><?php echo ucfirst($user_role); ?> Dashboard</h1>
        <p class="page-subtitle text-muted">
            <?php echo $user_role === "admin" 
                ? "Manage and oversee the entire system in one place." 
                : "Stay on top of your tasks and weekly performance."; ?>
        </p>
    </div>

    <?php
    if ($user_role === 'admin') {
        include "./includes/admin-dashboard.php";
    } else {
        include "./includes/employer-dashbord.php";
    }
    ?>
</div>
</div>
        <script src="js/script.js"></script>

</body>
</html>
