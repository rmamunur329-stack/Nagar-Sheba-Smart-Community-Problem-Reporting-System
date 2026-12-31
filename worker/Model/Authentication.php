<?php
require_once __DIR__ . "/Database.php";

function authenticateWorker($login, $password, $departmentId) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT users.id, users.username, users.password_hash,
         COALESCE(workers.worker_code, users.email) AS worker_id
         FROM users LEFT JOIN workers ON workers.user_id = users.id
         WHERE (workers.worker_code = ? OR users.email = ?) AND users.department_id = ?
         AND users.role = 'worker' AND users.status = 'active'"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("ssi", $login, $login, $departmentId);
    $rows = getRows($stmt);
    if (count($rows) === 1 && password_verify($password, $rows[0]["password_hash"])) {
        return $rows[0];
    }
    return null;
}
