<?php
require_once __DIR__ . "/../../auth.php";
requireWorker();
require_once __DIR__ . "/../../Model/Task.php";

$photo = getPhotoName((int) textInput($_GET, "id"), $_SESSION["LoggedInId"]);
$path = __DIR__ . "/../../../uploads/reports/" . $photo;
if ($photo === "" || !is_file($path)) {
    http_response_code(404);
    die("Photo not found.");
}
header("Content-Type: " . mime_content_type($path));
header("X-Content-Type-Options: nosniff");
readfile($path);
