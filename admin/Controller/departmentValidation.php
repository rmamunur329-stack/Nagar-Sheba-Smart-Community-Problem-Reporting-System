<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Department.php";
require_once __DIR__ . "/../Model/AuditLog.php";

$editId = idInput($_POST, "id");
if ($editId && !getDepartment($editId)) { die("Department not found."); }
$departmentName = textInput($_POST, "DepartmentName");
$departmentEmail = textInput($_POST, "DepartmentEmail");
$departmentPhone = textInput($_POST, "DepartmentPhone");
$departmentDescription = textInput($_POST, "DepartmentDescription");
$departmentStatus = textInput($_POST, "DepartmentStatus");
$errors = [];

if (mb_strlen($departmentName) > 100 ||
    !preg_match("/^[\\p{L}\\p{M}0-9 &.,'()-]+$/u", $departmentName)) {
    $errors["DepartmentName"] = "Enter a valid department name.";
} elseif (departmentNameExists($departmentName, $editId)) {
    $errors["DepartmentName"] = "Department already exists.";
}
if (strlen($departmentEmail) > 254 ||
    !filter_var($departmentEmail, FILTER_VALIDATE_EMAIL)) {
    $errors["DepartmentEmail"] = "Enter a valid email address.";
}
if ($departmentPhone !== "" &&
    !preg_match("/^\+?[0-9-]{6,19}$/", $departmentPhone)) {
    $errors["DepartmentPhone"] = "Enter a valid phone number.";
}
if (mb_strlen($departmentDescription) > 500) {
    $errors["DepartmentDescription"] = "Description is too long.";
}
if (!in_array($departmentStatus, ["active", "inactive"], true)) {
    $errors["DepartmentStatus"] = "Select a status.";
}

if (empty($errors)) {
    if ($editId) {
        $ok = updateDepartment($editId, $departmentName, $departmentEmail,
            $departmentPhone, $departmentDescription, $departmentStatus);
    } else {
        $ok = addDepartment($departmentName, $departmentEmail,
            $departmentPhone, $departmentDescription, $departmentStatus);
    }
    if ($ok) {
        addAuditLog($_SESSION["LoggedInUsername"], $editId ? "update" : "create",
            "Department: " . $departmentName);
        redirectWithMessage("manage-departments.php",
            $editId ? "Department updated." : "Department added.");
    }
    $errors["Form"] = "Could not save the department.";
}
require __DIR__ . "/../View/manage-departments.php";
