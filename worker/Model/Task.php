<?php
require_once __DIR__ . "/Database.php";

function taskStatuses() {
    return [
        "assigned" => "Assigned",
        "in_progress" => "In Progress",
        "awaiting_verification" => "Resolved",
        "resolved" => "Verified"
    ];
}

function reportStatus($taskStatus) {
    return array_search($taskStatus, taskStatuses(), true) ?: "";
}

function showTaskLabels($rows) {
    for ($i = 0; $i < count($rows); $i++) {
        $rows[$i]["status"] = taskStatuses()[$rows[$i]["status"]] ?? $rows[$i]["status"];
        if (isset($rows[$i]["priority"])) {
            $rows[$i]["priority"] = ucfirst($rows[$i]["priority"]);
        }
    }
    return $rows;
}

function countTasks($userId, $status) {
    global $conn;
    $reportStatus = reportStatus($status);
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM reports WHERE worker_id = ? AND status = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("is", $userId, $reportStatus);
    $rows = getRows($stmt);
    return $rows[0]["total"];
}

function getOpenTasks($userId, $search = "", $priority = "") {
    global $conn;
    $pattern = "%" . $search . "%";
    $stmt = $conn->prepare(
        "SELECT id, title, location, priority, due_date AS deadline, status FROM reports
         WHERE worker_id = ? AND status IN ('assigned', 'in_progress')
         AND (CONCAT('T', id) LIKE ? OR title LIKE ? OR location LIKE ?)
         AND (? = '' OR priority = ?)
         ORDER BY id"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("isssss", $userId, $pattern, $pattern, $pattern, $priority, $priority);
    return showTaskLabels(getRows($stmt));
}

function getFinishedTasks($userId, $status = "") {
    global $conn;
    $reportStatus = reportStatus($status);
    $stmt = $conn->prepare(
        "SELECT reports.id, reports.title, reports.location, reports.status,
         MAX(report_updates.work_date) AS finished_date
         FROM reports JOIN report_updates ON report_updates.report_id = reports.id
         WHERE reports.worker_id = ? AND reports.status IN ('awaiting_verification', 'resolved')
         AND report_updates.status = 'awaiting_verification'
         AND (? = '' OR reports.status = ?)
         GROUP BY reports.id, reports.title, reports.location, reports.status
         ORDER BY finished_date DESC"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("iss", $userId, $reportStatus, $reportStatus);
    return showTaskLabels(getRows($stmt));
}

function getTask($id, $userId) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT reports.id, reports.title, reports.description, reports.location,
         reports.priority, reports.status, reports.due_date AS deadline,
         users.name AS citizen_name
         FROM reports JOIN users ON users.id = reports.citizen_id
         WHERE reports.id = ? AND reports.worker_id = ?"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("ii", $id, $userId);
    $rows = showTaskLabels(getRows($stmt));
    return $rows[0] ?? null;
}

function getTaskUpdates($taskId) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, status, COALESCE(work_date, DATE(created_at)) AS work_date, note, photo
         FROM report_updates
         WHERE report_id = ?
         AND status IN ('assigned', 'in_progress', 'awaiting_verification', 'resolved')
         ORDER BY id"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $taskId);
    return showTaskLabels(getRows($stmt));
}

function isOpenTask($task) {
    return $task["status"] === "Assigned" || $task["status"] === "In Progress";
}

function saveTaskUpdate($taskId, $userId, $status, $workDate, $note, $photo) {
    global $conn;
    $reportStatus = reportStatus($status);
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "UPDATE reports SET status = ?, worker_note = ?, after_photo = ?
         WHERE id = ? AND worker_id = ? AND status IN ('assigned', 'in_progress')"
    );
    $stmt->bind_param("sssii", $reportStatus, $note, $photo, $taskId, $userId);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
        $stmt = $conn->prepare(
            "INSERT INTO report_updates (report_id, user_id, status, work_date, note, photo)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iissss", $taskId, $userId, $reportStatus, $workDate, $note, $photo);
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

function getPhotoName($updateId, $userId) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT report_updates.photo FROM report_updates
         JOIN reports ON report_updates.report_id = reports.id
         WHERE report_updates.id = ? AND reports.worker_id = ?"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("ii", $updateId, $userId);
    $rows = getRows($stmt);
    return $rows[0]["photo"] ?? "";
}
