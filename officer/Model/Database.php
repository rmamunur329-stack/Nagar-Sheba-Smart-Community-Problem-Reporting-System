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
