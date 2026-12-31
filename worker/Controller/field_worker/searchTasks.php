<?php
require_once __DIR__ . "/../../auth.php";
requireWorkerJson();
require_once __DIR__ . "/../../Model/Task.php";

$search = textInput($_GET, "search");
$priority = textInput($_GET, "priority");
if (!in_array($priority, ["", "High", "Medium", "Low"], true)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid priority."]);
    exit;
}

$tasks = getOpenTasks($_SESSION["LoggedInId"], $search, $priority);
for ($i = 0; $i < count($tasks); $i++) {
    $tasks[$i]["deadline"] = showDate($tasks[$i]["deadline"]);
}
echo json_encode($tasks);
