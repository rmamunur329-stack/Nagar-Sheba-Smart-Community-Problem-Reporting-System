<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/AuditLog.php";
require_once __DIR__ . "/uploader.php";
$id = idInput($_POST, "id");
$user = getUser($id);
if (!$user) { die("User not found."); }
if ($id === (int) $_SESSION["LoggedInId"]) {
    redirectWithMessage("manage-users.php", "You cannot delete your own account.");
}
if (deleteUser($id)) {
    deleteUpload($user["photo"]);
    addAuditLog($_SESSION["LoggedInUsername"], "delete", "User: " . $user["username"]);
    redirectWithMessage("manage-users.php", "User deleted.");
}
redirectWithMessage("manage-users.php",
    "Delete failed. This user has reports; block the account instead.");
