<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
require_once __DIR__ . "/../Model/Officer.php";

$field = textInput($_GET, "field");
$value = textInput($_GET, "value");
if ($value === "" || strlen($value) > 254 ||
    !in_array($field, ["officerid", "email"], true)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid request."]);
    exit;
}
if ($field === "officerid") {
    $exists = officerCodeExists(strtoupper($value));
} else {
    $exists = emailExists($value);
}
echo json_encode(["exists" => $exists]);
