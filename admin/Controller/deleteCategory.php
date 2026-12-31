<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Category.php";
require_once __DIR__ . "/../Model/AuditLog.php";
require_once __DIR__ . "/uploader.php";
$id = idInput($_POST, "id");
$category = getCategory($id);
if (!$category) { die("Category not found."); }
if (deleteCategory($id)) {
    deleteUpload($category["icon"]);
    addAuditLog($_SESSION["LoggedInUsername"], "delete",
        "Category: " . $category["name"]);
    redirectWithMessage("manage-categories.php", "Category deleted.");
}
redirectWithMessage("manage-categories.php",
    "Delete failed. Reports still use this category; make it inactive instead.");
