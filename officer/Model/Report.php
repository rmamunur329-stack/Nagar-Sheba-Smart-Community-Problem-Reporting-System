<?php
require_once __DIR__ . "/Database.php";

function fetchAllRows($sql, $types = "", $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) { databaseError(); }
    if ($types !== "") {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

function runChange($sql, $types, $params) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) { return -1; }
    $stmt->bind_param($types, ...$params);
    if (!$stmt->execute()) { $stmt->close(); return -1; }
    $changed = $stmt->affected_rows;
    $stmt->close();
    return $changed;
}

function getReportCounts($department) {
    $rows = fetchAllRows(
        "SELECT
            COUNT(*) AS total,
            SUM(status IN ('pending', 'info_needed')) AS pending,
            SUM(status IN ('accepted', 'assigned', 'in_progress')) AS progress,
            SUM(status = 'awaiting_verification') AS verify,
            SUM(status = 'resolved') AS resolved
         FROM reports WHERE department_id = ?",
        "i", [$department]
    );
    $counts = $rows[0];
    foreach ($counts as $key => $value) {
        $counts[$key] = (int) $value;
    }
    return $counts;
}

function getRecentReports($department, $limit = 5) {
    return fetchAllRows(
        "SELECT id, title, location, status FROM reports
         WHERE department_id = ? ORDER BY created_at DESC, id DESC LIMIT ?",
        "ii", [$department, $limit]
    );
}

function getCategories($department) {
    $rows = fetchAllRows(
        "SELECT DISTINCT c.name AS category
         FROM reports r JOIN categories c ON c.id = r.category_id
         WHERE r.department_id = ? ORDER BY c.name",
        "i", [$department]
    );
    return array_column($rows, "category");
}

function searchReports($department, $keyword = "", $category = "", $status = "") {
    $sql = "SELECT r.id, r.title, c.name AS category, r.location, r.created_at,
                r.priority, r.status
            FROM reports r JOIN categories c ON c.id = r.category_id
            WHERE r.department_id = ?";
    $types = "i";
    $params = [$department];

    if ($keyword !== "") {
        $sql .= " AND (r.title LIKE ? OR r.location LIKE ?)";
        $pattern = "%" . $keyword . "%";
        $types .= "ss";
        $params[] = $pattern;
        $params[] = $pattern;
    }
    if ($category !== "") {
        $sql .= " AND c.name = ?";
        $types .= "s";
        $params[] = $category;
    }
    if ($status !== "") {
        $sql .= " AND r.status = ?";
        $types .= "s";
        $params[] = $status;
    }
    $sql .= " ORDER BY r.created_at DESC, r.id DESC";
    return fetchAllRows($sql, $types, $params);
}

function getReport($id, $department) {
    $rows = fetchAllRows(
        "SELECT r.*, k.name AS category, c.name AS citizen_name, w.name AS worker_name
         FROM reports r
         JOIN categories k ON k.id = r.category_id
         JOIN users c ON c.id = r.citizen_id
         LEFT JOIN users w ON w.id = r.worker_id
         WHERE r.id = ? AND r.department_id = ?",
        "ii", [$id, $department]
    );
    return $rows[0] ?? null;
}

function getReportHistory($reportId) {
    return fetchAllRows(
        "SELECT h.status, h.note, h.created_at, u.name
         FROM report_updates h JOIN users u ON u.id = h.user_id
         WHERE h.report_id = ? ORDER BY h.id",
        "i", [$reportId]
    );
}

function addReportUpdate($reportId, $userId, $status, $note) {
    return runChange(
        "INSERT INTO report_updates (report_id, user_id, status, note)
         VALUES (?, ?, ?, ?)",
        "iiss", [$reportId, $userId, $status, $note]
    );
}

function decideReport($id, $department, $status, $priority, $remarks) {
    return runChange(
        "UPDATE reports SET status = ?, priority = ?, officer_remarks = ?
         WHERE id = ? AND department_id = ? AND status IN ('pending', 'info_needed')",
        "sssii", [$status, $priority, $remarks, $id, $department]
    );
}

function getWorkers($department) {
    return fetchAllRows(
        "SELECT u.id, u.name, COUNT(r.id) AS active_tasks
         FROM users u
         LEFT JOIN reports r ON r.worker_id = u.id
             AND r.status IN ('assigned', 'in_progress', 'awaiting_verification')
         WHERE u.role = 'worker' AND u.status = 'active' AND u.department_id = ?
         GROUP BY u.id, u.name ORDER BY u.name",
        "i", [$department]
    );
}

function workerInDepartment($workerId, $department) {
    $rows = fetchAllRows(
        "SELECT id FROM users WHERE id = ? AND role = 'worker' AND status = 'active' AND department_id = ?",
        "ii", [$workerId, $department]
    );
    return count($rows) > 0;
}

function getAssignableReports($department) {
    return fetchAllRows(
        "SELECT id, title FROM reports
         WHERE department_id = ? AND status IN ('pending', 'accepted')
         ORDER BY id",
        "i", [$department]
    );
}

function assignWorker($id, $department, $workerId, $priority, $dueDate, $instructions) {
    return runChange(
        "UPDATE reports SET worker_id = ?, priority = ?, due_date = ?,
         instructions = ?, status = 'assigned'
         WHERE id = ? AND department_id = ? AND status IN ('pending', 'accepted')",
        "isssii", [$workerId, $priority, $dueDate, $instructions, $id, $department]
    );
}

function getReportsToVerify($department) {
    return fetchAllRows(
        "SELECT r.id, r.title, r.location, w.name AS worker_name
         FROM reports r LEFT JOIN users w ON w.id = r.worker_id
         WHERE r.department_id = ? AND r.status = 'awaiting_verification'
         ORDER BY r.id",
        "i", [$department]
    );
}

function verifyReport($id, $department, $approve, $remarks) {
    $newStatus = $approve ? "resolved" : "in_progress";
    return runChange(
        "UPDATE reports SET status = ?, officer_remarks = ?
         WHERE id = ? AND department_id = ? AND status = 'awaiting_verification'",
        "ssii", [$newStatus, $remarks, $id, $department]
    );
}

function reportFilters($from, $to, $status, &$sql, &$types, &$params) {
    if ($from !== "") { $sql .= " AND r.created_at >= ?"; $types .= "s"; $params[] = $from; }
    if ($to !== "") { $sql .= " AND r.created_at <= ?"; $types .= "s"; $params[] = $to; }
    if ($status !== "") { $sql .= " AND r.status = ?"; $types .= "s"; $params[] = $status; }
}

function getCategorySummary($department, $from = "", $to = "", $status = "") {
    $sql = "SELECT c.name AS category,
                COUNT(*) AS total,
                SUM(r.status IN ('pending', 'info_needed')) AS pending,
                SUM(r.status IN ('accepted', 'assigned', 'in_progress', 'awaiting_verification')) AS progress,
                SUM(r.status = 'resolved') AS resolved
            FROM reports r JOIN categories c ON c.id = r.category_id
            WHERE r.department_id = ?";
    $types = "i";
    $params = [$department];
    reportFilters($from, $to, $status, $sql, $types, $params);
    $sql .= " GROUP BY c.name ORDER BY total DESC";
    return fetchAllRows($sql, $types, $params);
}

function getDepartmentReports($department, $from = "", $to = "", $status = "") {
    $sql = "SELECT r.id, r.title, r.created_at, r.status, w.name AS worker_name
            FROM reports r LEFT JOIN users w ON w.id = r.worker_id
            WHERE r.department_id = ?";
    $types = "i";
    $params = [$department];
    reportFilters($from, $to, $status, $sql, $types, $params);
    $sql .= " ORDER BY r.created_at DESC, r.id DESC";
    return fetchAllRows($sql, $types, $params);
}
