<?php
require_once __DIR__ . "/Database.php";

function addAuditLog($username, $action, $details) {
    return changeRecord(
        "INSERT INTO audit_logs (username, action, details, ip_address)
         VALUES (?, ?, ?, ?)",
        "ssss", [$username, $action, $details, $_SERVER["REMOTE_ADDR"] ?? ""]
    );
}

function getAuditLogs($search, $action, $date, $page, $perPage) {
    $pattern = "%" . $search . "%";
    return selectRecords(
        "SELECT id, username, action, details, ip_address, created_at
         FROM audit_logs
         WHERE (username LIKE ? OR details LIKE ?)
            AND (? = '' OR action = ?)
            AND (? = '' OR DATE(created_at) = ?)
         ORDER BY id DESC LIMIT ? OFFSET ?",
        "ssssssii", [$pattern, $pattern, $action, $action, $date, $date,
            $perPage + 1, ($page - 1) * $perPage]
    );
}
