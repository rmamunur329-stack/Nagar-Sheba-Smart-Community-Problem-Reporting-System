<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
postOnly();
require_once __DIR__ . "/../Model/Report.php";

$department = $_SESSION["Department"];
$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid report ID."); }
if (!getReport($id, $department)) { die("Report not found in your department."); }

$decision = textInput($_POST, "decision");
$priority = textInput($_POST, "priority");
$remarks = textInput($_POST, "remarks");
$errors = [];

$newStatus = ["accept" => "accepted", "reject" => "rejected", "info" => "info_needed"];
if (!isset($newStatus[$decision])) {
    $errors["decision"] = "Select a valid decision.";
}
if (!in_array($priority, ["high", "medium", "low"], true)) {
    $errors["priority"] = "Select a valid priority.";
}
if ($decision === "reject" || $decision === "info") {
    if ($remarks === "") {
        $errors["remarks"] = "Remarks are required when you reject a report or ask for more information.";
    } elseif (mb_strlen($remarks) < 5) {
        $errors["remarks"] = "Remarks need at least 5 characters.";
    }
}
if (mb_strlen($remarks) > 500) {
    $errors["remarks"] = "Remarks are too long (max 500 characters).";
}

if (empty($errors)) {
    $status = $newStatus[$decision];
    if (decideReport($id, $department, $status, $priority, $remarks) === 1) {
        addReportUpdate($id, $_SESSION["LoggedInId"], $status, $remarks);
        $_SESSION["DetailsMessage"] = "Decision saved: " . statusLabel($status) . ".";
        header("Location: ../View/report-details.php?id=" . $id);
        exit;
    }
    $errors["Form"] = "A decision was already made on this report.";
}
require __DIR__ . "/../View/report-details.php";
