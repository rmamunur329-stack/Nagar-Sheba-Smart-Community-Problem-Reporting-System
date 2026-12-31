<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
$file = textInput($_GET, "file");
if (!isAdmin() && $file !== currentAccount()["photo"]) {
    http_response_code(403);
    die("Access denied.");
}
$path = __DIR__ . "/../uploads/" . $file;
if (!preg_match("/^[a-f0-9]{32}\.(jpg|png)$/D", $file) || !is_file($path)) {
    http_response_code(404);
    die("Photo not found.");
}
header("Content-Type: " . (substr($file, -4) === ".png" ? "image/png" : "image/jpeg"));
header("X-Content-Type-Options: nosniff");
readfile($path);
