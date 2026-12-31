<?php
require_once __DIR__ . "/../../auth.php";
requireWorkerJson();
require_once __DIR__ . "/../../Model/Task.php";

$task = getTask((int) textInput($_GET, "id"), $_SESSION["LoggedInId"]);
if (!$task) {
    http_response_code(404);
    echo json_encode(["error" => "Task not found."]);
    exit;
}
echo json_encode(["id" => $task["id"], "status" => $task["status"]]);
