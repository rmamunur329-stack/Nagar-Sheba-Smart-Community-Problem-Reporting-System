<?php
require_once __DIR__ . "/Database.php";

function getDepartments() {
    global $conn;
    $result = $conn->query("SELECT id, name FROM departments WHERE status = 'active' ORDER BY id");
    if (!$result) { databaseError(); }
    return $result->fetch_all(MYSQLI_ASSOC);
}

function departmentExists($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM departments WHERE id = ? AND status = 'active'");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    return count(getRows($stmt)) > 0;
}

function workerIdExists($workerId) {
    global $conn;
    $stmt = $conn->prepare("SELECT user_id FROM workers WHERE worker_code = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $workerId);
    return count(getRows($stmt)) > 0;
}

function emailExists($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $email);
    return count(getRows($stmt)) > 0;
}

function registerWorker($name, $workerId, $email, $phone, $gender, $departmentId, $hash) {
    global $conn;
    $username = strtolower(str_replace("-", "_", $workerId));
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "INSERT INTO users (name, username, email, phone, password_hash, role, department_id)
         VALUES (?, ?, ?, ?, ?, 'worker', ?)"
    );
    $stmt->bind_param("sssssi", $name, $username, $email, $phone, $hash, $departmentId);
    $ok = $stmt->execute();
    $userId = $conn->insert_id;
    $stmt->close();

    if ($ok) {
        $stmt = $conn->prepare("INSERT INTO workers (user_id, worker_code, gender) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $userId, $workerId, $gender);
        $ok = $stmt->execute();
        $stmt->close();
    }

    if ($ok) {
        $conn->commit();
    } else {
        $conn->rollback();
    }
    return $ok;
}

function getWorker($id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT users.name, COALESCE(workers.worker_code, users.username) AS worker_id,
         departments.name AS department
         FROM users JOIN departments ON users.department_id = departments.id
         LEFT JOIN workers ON workers.user_id = users.id
         WHERE users.id = ? AND users.role = 'worker' AND users.status = 'active'"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    $rows = getRows($stmt);
    return $rows[0] ?? null;
}
