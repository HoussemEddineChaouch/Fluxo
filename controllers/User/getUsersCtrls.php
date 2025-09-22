<?php

function get_all_users($conn) {
    try {
        $sql = "SELECT * FROM users WHERE role = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute(["employee"]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (count($users) === 0) {
            return 0;
        }
        return $users;
    } catch (PDOException $e) {
        return 0;
    }
}

function add_user($conn, $fullname, $username, $password, $role) {
    try {

        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            return 0; 
        }
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$fullname, $username, $hashedPassword, $role]);
        return $conn->lastInsertId();

    } catch (PDOException $e) {
        return 0; 
    }
}


function get_user_byId($conn, $userId) {
    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");        
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            return 0;
        }
        return $user;
    } catch (PDOException $e) {
        return 0;
    }
}

function update_user_byId($conn, $data) {
    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$data['id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return ["value" => 0 , "Message" => "User not found"]; 
        }

        $full_name = htmlspecialchars(trim($data['full_name']));
        $username  = htmlspecialchars(trim($data['username']));
        $role      = htmlspecialchars(trim($data['role']));

        if (!empty($data['password'])) {
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users 
                SET full_name = ?, username = ?, password = ?, role = ? 
                WHERE id = ?");
            $stmt->execute([$full_name, $username, $password, $role, $data['id']]);
        } else {
            $stmt = $conn->prepare("UPDATE users 
                SET full_name = ?, username = ?, role = ? 
                WHERE id = ?");
            $stmt->execute([$full_name, $username, $role, $data['id']]);
        }

        return 1;

    } catch (PDOException $e) {
        return 0; 
    }
}

function delete_user_byId($conn, $data) {
    try {
        $sql = "DELETE FROM users WHERE id = ? AND role = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        if ($stmt->rowCount() > 0) {
            return ["success" => true, "message" => "User deleted successfully"];
        } else {
            return ["success" => false, "message" => "User not found"];
        }
    } catch (PDOException $e) {
        return ["success" => false, "message" => "Error: " . $e->getMessage()];
    }
}

function get_profile($conn, $data) {
    try {
        $sql = "SELECT * FROM users WHERE id = ? AND role = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute($data); // $data = [$id, $role]

        $user_profile = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user_profile) {
            return ["success" => false, "message" => "User not found!"];
        }

        return ["success" => true, "user" => $user_profile];

    } catch(PDOException $e) {
        return ["success" => false, "message" => "Error: " . $e->getMessage()];
    }
}



function update_user_profile($conn, $data) {
    try {
        if ($data['password']) {
            $sql = "UPDATE users SET full_name = ?, username = ?, password = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$data['full_name'], $data['username'], $data['password'], $data['id']]);
        } else {
            $sql = "UPDATE users SET full_name = ?, username = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$data['full_name'], $data['username'], $data['id']]);
        }
        if ($stmt->rowCount() > 0) {
            return ["success" => true];
        } else {
            return ["success" => false, "message" => "No changes made or username already exists."];
        }
    } catch (PDOException $e) {
        return ["success" => false, "message" => "Error: " . $e->getMessage()];
    }
}


?> 
