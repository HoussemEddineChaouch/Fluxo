<?php

function get_all_tasks($conn) {
    try {
        $sql = "SELECT tasks.*, users.full_name AS assigned_user 
                FROM tasks 
                INNER JOIN users ON tasks.assigned_to = users.id 
                ORDER BY tasks.due_date ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return count($tasks) === 0 ? 0 : $tasks;
    } catch (PDOException $e) {
        return 0;
    }
}
function create_task($conn, $data) {
    try {
        $sql = "INSERT INTO tasks (title, description, assigned_to, due_date, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $success = $stmt->execute($data);

        if ($success && $stmt->rowCount() > 0) {
            return ["success" => true, "message" => "Task assigned successfully"];
        }
        return ["success" => false, "message" => "Failed to create new task"];
    } catch (PDOException $e) {
        return ["success" => false, "message" => "Database error: " . $e->getMessage()];
    }
}



function get_task_by_id($conn, $taskId) {
    try {
        $sql = "SELECT t.id, t.title, t.description, t.status, t.assigned_to, t.due_date , t.created_at, 
                       u.full_name AS assigned_user
                FROM tasks t
                LEFT JOIN users u ON t.assigned_to = u.id
                WHERE t.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$taskId]); 
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($task) {
            return ["success" => true, "data" => $task];
        } else {
            return ["success" => false, "message" => "Task not found"];
        }
    } catch (PDOException $e) {
        return ["success" => false, "message" => "Database error: " . $e->getMessage()];
    }
}



function delete_task_byId($conn, $id) {
    try {
        $sql = "DELETE FROM tasks WHERE id = ?"; 
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]); 
        if ($stmt->rowCount() > 0) {
            return ["success" => true, "message" => "Task deleted successfully"];
        } else {
            return ["success" => false, "message" => "Task not found!"];
        }
    } catch (PDOException $e) {
        return ["success" => false, "message" => "Error: " . $e->getMessage()];
    }
}


function update_task_by_id($conn, $data) {
    try {

        $sql = "UPDATE tasks 
                SET title = ?, 
                    description = ?, 
                    assigned_to = ?, 
                    status = ?,
                    due_date = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $success = $stmt->execute([
            $data['title'], 
            $data['description'], 
            $data['assigned_to'], 
            $data['status'], 
            $data['due_date'], 
            $data['id'], 
            
        ]);

        if ($success && $stmt->rowCount() > 0) {
            return ["success" => true, "message" => "Task updated successfully"];
        } else {
            return ["success" => false, "message" => "No changes made or task not found"];
        }

    } catch (PDOException $e) {
        return ["success" => false, "message" => "Database error: " . $e->getMessage()];
    }
}

function get_my_tasks($conn, $userId) {
    try {
        $sql = "SELECT * FROM tasks WHERE assigned_to = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$userId]);

        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return 0;
        }
    } catch (PDOException $e) {
        return [];
    }
}

function get_specifc_task($conn , $taskId) {
       try {
        $sql = "SELECT * FROM tasks WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$taskId]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
       if (count($task) === 0) {
            return 0;
        }
        return $task;
    } catch (PDOException $e) {
        return 0;
    }
}

function update_task_status($conn, $data) {
    try {
        $sql = "UPDATE tasks SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$data['status'], $data['id']]);

        if ($stmt->rowCount() > 0) {
            return ["success" => true, "message" => "Task updated successfully"];
        } else {
            return ["success" => false, "message" => "No changes made or task not found"];
        }
    } catch (PDOException $e) {
        return ["success" => false, "message" => "Database error: " . $e->getMessage()];
    }
}


function get_tasks_due_today($conn) {
    try {
        $today = date('Y-m-d');
        $stmt = $conn->prepare("
            SELECT t.id, t.title, t.description, t.status, t.due_date,
                   u.full_name AS assigned_user
            FROM tasks t
            LEFT JOIN users u ON t.assigned_to = u.id
            WHERE DATE(t.due_date) = ?
            ORDER BY t.due_date ASC
        ");
        $stmt->execute([$today]);
        return ["success" => true, "tasks" => $stmt->fetchAll(PDO::FETCH_ASSOC)];
    } catch (PDOException $e) {
        return ["success" => false, "tasks" => []];
    }
}

function get_tasks_due_this_week($conn) {
    try {
        $monday = date('Y-m-d', strtotime('monday this week'));
        $sunday = date('Y-m-d', strtotime('sunday this week'));
        $stmt = $conn->prepare("
            SELECT t.id, t.title, t.description, t.status, t.due_date,
                   u.full_name AS assigned_user
            FROM tasks t
            LEFT JOIN users u ON t.assigned_to = u.id
            WHERE DATE(t.due_date) BETWEEN ? AND ?
            ORDER BY t.due_date ASC
        ");
        $stmt->execute([$monday, $sunday]);
        return ["success" => true, "tasks" => $stmt->fetchAll(PDO::FETCH_ASSOC)];
    } catch (PDOException $e) {
        return ["success" => false, "tasks" => []];
    }
}

function get_tasks_overdue($conn) {
    try {
        $today = date('Y-m-d');
        $stmt = $conn->prepare("
            SELECT t.id, t.title, t.description, t.status, t.due_date,
                   u.full_name AS assigned_user
            FROM tasks t
            LEFT JOIN users u ON t.assigned_to = u.id
            WHERE DATE(t.due_date) < ? AND t.status != 'Completed'
            ORDER BY t.due_date ASC
        ");
        $stmt->execute([$today]);
        return ["success" => true, "tasks" => $stmt->fetchAll(PDO::FETCH_ASSOC)];
    } catch (PDOException $e) {
        return ["success" => false, "tasks" => []];
    }
}


// Tasks due today for this user
function get_my_tasks_due_today($conn, $userId) {
    try {
        $stmt = $conn->prepare("SELECT * FROM tasks WHERE assigned_to = ? AND DATE(due_date) = CURDATE()");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

// Tasks due this week for this user
function get_my_tasks_due_this_week($conn, $userId) {
    try {
        $stmt = $conn->prepare("
            SELECT * FROM tasks 
            WHERE assigned_to = ? 
            AND YEARWEEK(due_date, 1) = YEARWEEK(CURDATE(), 1)
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

// Overdue tasks for this user
function get_my_tasks_overdue($conn, $userId) {
    try {
        $stmt = $conn->prepare("SELECT * FROM tasks WHERE assigned_to = ? AND due_date < CURDATE() AND status != 'completed'");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}


?>
