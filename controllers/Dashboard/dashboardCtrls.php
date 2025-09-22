<?php

function get_dashboard_admin_counts($conn) {
    try {
        $sql = "
            SELECT
                (SELECT COUNT(*) FROM users WHERE role = 'employee') AS total_employees,
                COUNT(*) AS total_tasks,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS tasks_pending,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS tasks_in_progress,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS tasks_completed,
                SUM(CASE WHEN due_date < CURDATE() AND status != 'completed' THEN 1 ELSE 0 END) AS tasks_overdue
            FROM tasks
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $counts = $stmt->fetch(PDO::FETCH_ASSOC);

        return ["success" => true, "data" => $counts];
    } catch (PDOException $e) {
        return ["success" => false, "message" => "Error: " . $e->getMessage()];
    }
}

function get_users_chart_data($conn, $days = 7) {
    try {
        $sql = "
            SELECT DATE(created_at) AS day, COUNT(*) AS count
            FROM users
            WHERE created_at >= CURDATE() - INTERVAL :days DAY
            GROUP BY DATE(created_at)
            ORDER BY DATE(created_at)
        ";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['days' => $days]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $labels = [];
        $counts = [];

        // Fill missing days with 0
        for ($i = $days - 1; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('D', strtotime($day)); // Mon, Tue, ...
            
            // Find the count for this day
            $found = false;
            foreach ($result as $row) {
                if ($row['day'] === $day) {
                    $counts[] = (int)$row['count'];
                    $found = true;
                    break;
                }
            }
            if (!$found) $counts[] = 0;
        }

        return ['success' => true, 'labels' => $labels, 'counts' => $counts];

    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

// Get dashboard counts for a specific employee

function get_employee_dashboard_counts($conn, $employeeId) {
    try {
        $sql = "
            SELECT
                COUNT(*) AS myTasks_count,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS myCompleted_count,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS myPending_count,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS myInprogress_count,
                SUM(CASE WHEN due_date = CURDATE() THEN 1 ELSE 0 END) AS myDueToday_count,
                SUM(CASE WHEN due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) THEN 1 ELSE 0 END) AS myDueNextWeek_count,
                SUM(CASE WHEN due_date < CURDATE() THEN 1 ELSE 0 END) AS myOverdue_count
            FROM tasks
            WHERE assigned_to = ?
        ";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$employeeId]);
        $counts = $stmt->fetch(PDO::FETCH_ASSOC);
// controllers/Dashboard/dashboardCtrls.php

/**
 * Get tasks completed per day for a specific employee (last 7 days)
 */
function get_employee_weekly_tasks($conn, $employee_id) {
    try {
        $sql = "
            SELECT 
                DATE(created_at) AS task_date, 
                COUNT(*) AS completed_count
            FROM tasks
            WHERE assigned_to = ? 
              AND status = 'completed' 
              AND created_at >= CURDATE() - INTERVAL 6 DAY
            GROUP BY DATE(created_at)
            ORDER BY DATE(created_at)
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$employee_id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Prepare labels and counts arrays
        $labels = [];
        $counts = [];
        // Fill with 0 for days without tasks
        for ($i = 6; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('D', strtotime($day)); // Mon, Tue, etc.
            $found = false;
            foreach ($rows as $row) {
                if ($row['task_date'] == $day) {
                    $counts[] = (int)$row['completed_count'];
                    $found = true;
                    break;
                }
            }
            if (!$found) $counts[] = 0;
        }

        return ["success" => true, "labels" => $labels, "counts" => $counts];
    } catch (PDOException $e) {
        return ["success" => false, "message" => "Error: " . $e->getMessage()];
    }
}

        return ["success" => true, "data" => $counts];
    } catch (PDOException $e) {
        return ["success" => false, "message" => $e->getMessage()];
    }
}




?>