<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
postOnly();
require_once __DIR__ . "/../Model/Report.php";

$department = $_SESSION["Department"];
$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid report ID."); }
if (!getReport($id, $department)) { die("Report not found in your department."); }

$workerId = filter_var($_POST["worker"] ?? 0, FILTER_VALIDATE_INT);
$priority = textInput($_POST, "priority");
$dueDate = textInput($_POST, "duedate");
$instructions = textInput($_POST, "instructions");
$errors = [];

if (!$workerId || !workerInDepartment($workerId, $department)) {
    $errors["worker"] = "Please select a field worker.";
}
if (!in_array($priority, ["high", "medium", "low"], true)) {
    $errors["priority"] = "Select a valid priority.";
}
$date = DateTime::createFromFormat("Y-m-d", $dueDate);
if ($dueDate === "") {
    $errors["duedate"] = "Please select a due date.";
} elseif (!$date || $date->format("Y-m-d") !== $dueDate) {
    $errors["duedate"] = "Enter a valid date.";
} elseif ($dueDate < date("Y-m-d")) {
    $errors["duedate"] = "Due date cannot be in the past.";
}
if (mb_strlen($instructions) > 500) {
    $errors["instructions"] = "Instructions are too long (max 500 characters).";
}

if (empty($errors)) {
    if (assignWorker($id, $department, $workerId, $priority, $dueDate, $instructions) === 1) {
        addReportUpdate($id, $_SESSION["LoggedInId"], "assigned",
            "Worker assigned. Due " . $dueDate . ". " . $instructions);
        $_SESSION["AssignMessage"] = "Worker assigned to R" . $id . ".";
        header("Location: ../View/assign-worker.php");
        exit;
    }
    $errors["Form"] = "This report cannot get a worker now.";
}
require __DIR__ . "/../View/assign-worker.php";
