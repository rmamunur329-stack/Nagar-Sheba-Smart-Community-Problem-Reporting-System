<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
postOnly();
require_once __DIR__ . "/../Model/Report.php";

$department = $_SESSION["Department"];
$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid report ID."); }
if (!getReport($id, $department)) { die("Report not found in your department."); }

$verifyDecision = textInput($_POST, "decision");
$remarks = textInput($_POST, "remarks");
$errors = [];

if (!isset($_POST["checked"])) {
    $errors["checked"] = "Please confirm that you have checked the photos and the work.";
}
if (!in_array($verifyDecision, ["approve", "reject"], true)) {
    $errors["decision"] = "Select approve or reject.";
}
if ($verifyDecision === "reject" && $remarks === "") {
    $errors["remarks"] = "Remarks are required when you send the work back.";
}
if (mb_strlen($remarks) > 500) {
    $errors["remarks"] = "Remarks are too long (max 500 characters).";
}

if (empty($errors)) {
    $approve = $verifyDecision === "approve";
    if (verifyReport($id, $department, $approve, $remarks) === 1) {
        $status = $approve ? "resolved" : "in_progress";
        $note = $approve ? "Work verified. " . $remarks : "Sent back to worker: " . $remarks;
        addReportUpdate($id, $_SESSION["LoggedInId"], $status, $note);
        $_SESSION["VerifyMessage"] = $approve
            ? "R" . $id . " is now Resolved."
            : "R" . $id . " was sent back to the worker.";
        header("Location: ../View/verify-resolution.php");
        exit;
    }
    $errors["Form"] = "This report is not waiting for verification.";
}
require __DIR__ . "/../View/verify-resolution.php";
