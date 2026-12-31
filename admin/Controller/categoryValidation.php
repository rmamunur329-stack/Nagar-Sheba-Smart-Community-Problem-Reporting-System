<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Category.php";
require_once __DIR__ . "/../Model/Department.php";
require_once __DIR__ . "/../Model/AuditLog.php";
require_once __DIR__ . "/uploader.php";

$editId = idInput($_POST, "id");
$oldCategory = null;
if ($editId) {
    $oldCategory = getCategory($editId);
    if (!$oldCategory) { die("Category not found."); }
}
$categoryName = textInput($_POST, "CategoryName");
$categoryDepartment = idInput($_POST, "CategoryDepartment");
$categoryDescription = textInput($_POST, "CategoryDescription");
$categoryStatus = textInput($_POST, "CategoryStatus");
$categoryIcon = $oldCategory["icon"] ?? "";
$errors = [];

if (mb_strlen($categoryName) > 100 ||
    !preg_match("/^[\\p{L}\\p{M}0-9 &.,'()-]+$/u", $categoryName)) {
    $errors["CategoryName"] = "Enter a valid category name.";
} elseif (categoryNameExists($categoryName, $editId)) {
    $errors["CategoryName"] = "Category already exists.";
}
if (!$categoryDepartment || !getDepartment($categoryDepartment)) {
    $errors["CategoryDepartment"] = "Select a department.";
}
if (mb_strlen($categoryDescription) > 500) {
    $errors["CategoryDescription"] = "Description is too long.";
}
if (!in_array($categoryStatus, ["active", "inactive"], true)) {
    $errors["CategoryStatus"] = "Select a status.";
}
$extension = validateUpload("CategoryIcon", $errors);

$newIcon = "";
if (empty($errors) && $extension !== "") {
    $newIcon = saveUpload("CategoryIcon", $extension, $errors);
}
if (empty($errors)) {
    $icon = $newIcon !== "" ? $newIcon : $categoryIcon;
    if ($editId) {
        $ok = updateCategory($editId, $categoryName, $categoryDepartment,
            $categoryDescription, $icon, $categoryStatus);
    } else {
        $ok = addCategory($categoryName, $categoryDepartment,
            $categoryDescription, $icon, $categoryStatus);
    }
    if ($ok) {
        if ($newIcon !== "") { deleteUpload($categoryIcon); }
        addAuditLog($_SESSION["LoggedInUsername"], $editId ? "update" : "create",
            "Category: " . $categoryName);
        redirectWithMessage("manage-categories.php",
            $editId ? "Category updated." : "Category added.");
    }
    deleteUpload($newIcon);
    $errors["Form"] = "Could not save the category.";
}
require __DIR__ . "/../View/manage-categories.php";
