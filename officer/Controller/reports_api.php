<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

function sendJson($status, $data) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    sendJson(405, ["error" => "Method not allowed."]);
}
if (!isOfficer()) {
    sendJson(401, ["error" => "Please log in as an officer."]);
}

require_once __DIR__ . "/../Model/Report.php";
$department = $_SESSION["Department"];

if (isset($_GET["summary"])) {
    sendJson(200, getReportCounts($department));
}

if (isset($_GET["id"])) {
    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) {
        sendJson(400, ["error" => "Report ID must be a positive number."]);
    }
    $report = getReport($id, $department);
    if (!$report) {
        sendJson(404, ["error" => "Report not found."]);
    }
    sendJson(200, [
        "id" => (int) $report["id"],
        "title" => $report["title"],
        "category" => $report["category"],
        "location" => $report["location"],
        "description" => $report["description"],
        "priority" => $report["priority"],
        "status" => $report["status"],
        "status_label" => statusLabel($report["status"]),
        "worker" => $report["worker_name"],
        "created_at" => $report["created_at"]
    ]);
}

$keyword = textInput($_GET, "keyword");
$category = textInput($_GET, "category");
$status = textInput($_GET, "status");
if (mb_strlen($keyword) > 100) {
    sendJson(400, ["error" => "Keyword is too long."]);
}
$reports = [];
foreach (searchReports($department, $keyword, $category, $status) as $row) {
    $reports[] = [
        "id" => (int) $row["id"],
        "title" => $row["title"],
        "location" => $row["location"],
        "status" => $row["status"],
        "status_label" => statusLabel($row["status"])
    ];
}
sendJson(200, $reports);
