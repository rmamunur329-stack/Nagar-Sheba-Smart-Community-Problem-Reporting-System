<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "", "nagar_sheba_db");
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed.");
}
$conn->set_charset("utf8mb4");
$conn->query("SET time_zone = '+06:00'");

function databaseError() {
    http_response_code(500);
    die("Database operation failed.");
}

function selectRecords($sql, $types = "", $values = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) { databaseError(); }
    if ($types !== "") { $stmt->bind_param($types, ...$values); }
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $stmt->close();
    return $result;
}

function changeRecord($sql, $types, $values) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) { return false; }
    $stmt->bind_param($types, ...$values);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
