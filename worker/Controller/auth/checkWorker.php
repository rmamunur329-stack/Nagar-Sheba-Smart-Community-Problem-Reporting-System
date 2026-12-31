<?php
require_once __DIR__ . "/../../auth.php";
require_once __DIR__ . "/../../Model/Worker.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

$field = textInput($_GET, "field");
$value = textInput($_GET, "value");

if ($value === "" || !in_array($field, ["workerid", "email"], true)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid request."]);
    exit;
}
if ($field === "workerid") {
    $exists = workerIdExists($value);
} else {
    $exists = emailExists($value);
}
echo json_encode(["exists" => $exists]);
