<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
require_once __DIR__ . "/../Model/Report.php";

$id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
$type = textInput($_GET, "type");
$report = ($id && $id > 0) ? getReport($id, $_SESSION["Department"]) : null;
if (!$report || !in_array($type, ["before", "after"], true)) {
    http_response_code(404);
    exit("Not found.");
}
$fileName = $type === "before" ? $report["photo"] : $report["after_photo"];
$path = __DIR__ . "/../../uploads/reports/" . basename($fileName);
if ($fileName === "" || !is_file($path)) {
    http_response_code(404);
    exit("Not found.");
}
$mime = mime_content_type($path);
if (!in_array($mime, ["image/jpeg", "image/png"], true)) {
    http_response_code(404);
    exit("Not found.");
}
header("Content-Type: " . $mime);
header("Content-Length: " . filesize($path));
readfile($path);
