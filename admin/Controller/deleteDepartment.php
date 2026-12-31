<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Department.php";
require_once __DIR__ . "/../Model/AuditLog.php";
$id = idInput($_POST, "id");
$department = getDepartment($id);
if (!$department) { die("Department not found."); }
if (deleteDepartment($id)) {
    addAuditLog($_SESSION["LoggedInUsername"], "delete",
        "Department: " . $department["name"]);
    redirectWithMessage("manage-departments.php", "Department deleted.");
}
redirectWithMessage("manage-departments.php",
    "Delete failed. Categories, officers or field workers still use this department; make it inactive instead.");
