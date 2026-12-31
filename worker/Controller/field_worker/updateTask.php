<?php
require_once __DIR__ . "/../../auth.php";
requireWorker();
postOnly();
require_once __DIR__ . "/../../Model/Task.php";

$userId = $_SESSION["LoggedInId"];
$taskId = (int) textInput($_POST, "task");
$newStatus = textInput($_POST, "newStatus");
$workDate = textInput($_POST, "workDate");
$note = textInput($_POST, "note");
$errors = [];

$task = getTask($taskId, $userId);
if (!$task || !isOpenTask($task)) {
    $errors["task"] = "Please select a task";
}

if (!in_array($newStatus, ["In Progress", "Resolved"], true)) {
    $errors["newStatus"] = "Please select a status";
}

$parts = explode("-", $workDate);
if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $workDate) ||
    !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
    $errors["workDate"] = "Please enter the work date";
} elseif ($workDate > date("Y-m-d")) {
    $errors["workDate"] = "Work date can not be in the future";
} elseif (!isset($errors["task"])) {
    $updates = getTaskUpdates($taskId);
    $lastDate = end($updates)["work_date"] ?? "";
    if ($workDate < $lastDate) {
        $errors["workDate"] = "Work date can not be before the last update (" . showDate($lastDate) . ")";
    }
}

if (mb_strlen($note) < 10) {
    $errors["note"] = "Please write at least 10 characters about the work";
} elseif (mb_strlen($note) > 500) {
    $errors["note"] = "Note can not be more than 500 characters";
}

$photoName = "";
$extension = "";
if ($newStatus === "Resolved") {
    $photo = $_FILES["photo"] ?? null;
    if ($photo === null || $photo["error"] === UPLOAD_ERR_NO_FILE) {
        $errors["photo"] = "Please add a photo of the finished work";
    } elseif ($photo["error"] === UPLOAD_ERR_INI_SIZE || $photo["size"] > 2 * 1024 * 1024) {
        $errors["photo"] = "Maximum size is 2 MB";
    } elseif ($photo["error"] !== UPLOAD_ERR_OK) {
        $errors["photo"] = "Upload failed";
    } else {
        $type = mime_content_type($photo["tmp_name"]);
        if ($type === "image/jpeg") {
            $extension = ".jpg";
        } elseif ($type === "image/png") {
            $extension = ".png";
        } else {
            $errors["photo"] = "Only JPG or PNG allowed";
        }
    }

    if (!isset($_POST["confirmWork"])) {
        $errors["confirmWork"] = "Please confirm that the work is finished";
    }
}

if (empty($errors) && $extension !== "") {
    $photoName = bin2hex(random_bytes(16)) . $extension;
    $destination = __DIR__ . "/../../../uploads/reports/" . $photoName;
    if (!move_uploaded_file($photo["tmp_name"], $destination)) {
        $errors["photo"] = "Could not save the photo";
    }
}

if (empty($errors)) {
    if (saveTaskUpdate($taskId, $userId, $newStatus, $workDate, $note, $photoName)) {
        $_SESSION["TaskMessage"] = "Task T" . $taskId . " updated successfully";
        header("Location: ../../View/field_worker/task-details.php?id=" . $taskId);
        exit;
    }
    if ($photoName !== "") { unlink($destination); }
    $errors["form"] = "Could not save the update. Please try again.";
}
require __DIR__ . "/../../View/field_worker/update-task.php";
