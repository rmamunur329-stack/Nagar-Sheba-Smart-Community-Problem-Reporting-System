<?php
require_once __DIR__ . "/Database.php";

function getDashboardCounts() {
    $result = selectRecords(
        "SELECT (SELECT COUNT(*) FROM users) AS users,
            (SELECT COUNT(*) FROM departments) AS departments,
            (SELECT COUNT(*) FROM categories) AS categories,
            (SELECT COUNT(*) FROM reports) AS reports,
            (SELECT COUNT(*) FROM reports WHERE status IN ('pending', 'info_needed')) AS pending,
            (SELECT COUNT(*) FROM reports WHERE status IN
                ('accepted', 'assigned', 'in_progress', 'awaiting_verification')) AS in_progress,
            (SELECT COUNT(*) FROM reports WHERE status = 'resolved') AS resolved"
    );
    return $result->fetch_assoc();
}

function getLatestReports() {
    return selectRecords(
        "SELECT reports.id, reports.title, reports.location,
            REPLACE(reports.status, '_', ' ') AS status,
            reports.created_at, categories.name AS category, users.name AS citizen
         FROM reports
         JOIN categories ON categories.id = reports.category_id
         JOIN users ON users.id = reports.citizen_id
         ORDER BY reports.id DESC LIMIT 5"
    );
}
