<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Setting.php";
require_once __DIR__ . "/../Model/AuditLog.php";
require_once __DIR__ . "/uploader.php";
$logo = getSettings()["logo"];
if ($logo === "") {
    redirectWithMessage("system-settings.php", "There is no logo to delete.");
}
if (saveSettings(["logo" => ""])) {
    deleteUpload($logo);
    addAuditLog($_SESSION["LoggedInUsername"], "delete", "Site logo");
    redirectWithMessage("system-settings.php", "Logo deleted.");
}
redirectWithMessage("system-settings.php", "Delete failed.");
