<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Department.php";
require_once __DIR__ . "/../Model/AuditLog.php";
require_once __DIR__ . "/uploader.php";

$editId = idInput($_POST, "id");
$oldUser = null;
if ($editId) {
    $oldUser = getUser($editId);
    if (!$oldUser) { die("User not found."); }
}
$userName = textInput($_POST, "UserName");
$userUsername = textInput($_POST, "UserUsername");
$userEmail = textInput($_POST, "UserEmail");
$userPhone = textInput($_POST, "UserPhone");
$userPassword = $_POST["UserPassword"] ?? "";
$userRole = textInput($_POST, "UserRole");
$userDepartment = idInput($_POST, "UserDepartment");
$userStatus = textInput($_POST, "UserStatus");
$userPhoto = $oldUser["photo"] ?? "";
$errors = [];

if (mb_strlen($userName) > 100 ||
    !preg_match("/^[\\p{L}\\p{M} .'-]+$/u", $userName)) {
    $errors["UserName"] = "Enter a valid name (letters, spaces, . ' and -).";
}
if (!preg_match("/^[A-Za-z0-9_]{3,50}$/", $userUsername)) {
    $errors["UserUsername"] = "Use 3–50 letters, numbers or underscores.";
} elseif (usernameExists($userUsername, $editId)) {
    $errors["UserUsername"] = "Username already exists.";
}
if (!($userEmail === "" && $userRole === "citizen") &&
    (strlen($userEmail) > 254 || !filter_var($userEmail, FILTER_VALIDATE_EMAIL))) {
    $errors["UserEmail"] = "Enter a valid email address.";
} elseif (emailExists($userEmail, $editId)) {
    $errors["UserEmail"] = "Email already exists.";
}
if ($userPhone !== "" && !preg_match("/^\+?[0-9-]{6,19}$/", $userPhone)) {
    $errors["UserPhone"] = "Enter a valid phone number.";
}
if (!($editId && $userPassword === "") && (!is_string($userPassword) ||
    strlen($userPassword) < 6 || strlen($userPassword) > 72 ||
    strpos($userPassword, "\0") !== false)) {
    $errors["UserPassword"] = "Use a password of 6–72 bytes.";
}
if (!isset(getRoles()[$userRole])) {
    $errors["UserRole"] = "Select a role.";
}
if (roleNeedsDepartment($userRole)) {
    if (!$userDepartment || !getDepartment($userDepartment)) {
        $errors["UserDepartment"] = "Select a department for this role.";
    }
} else {
    $userDepartment = null;
}
if (!in_array($userStatus, ["active", "blocked"], true)) {
    $errors["UserStatus"] = "Select a status.";
}
if ($editId === (int) $_SESSION["LoggedInId"] &&
    ($userRole !== "admin" || $userStatus !== "active")) {
    $errors["Form"] = "You cannot block yourself or remove your own admin role.";
}
$extension = validateUpload("UserPhoto", $errors);

$newPhoto = "";
if (empty($errors) && $extension !== "") {
    $newPhoto = saveUpload("UserPhoto", $extension, $errors);
}
if (empty($errors)) {
    $photo = $newPhoto !== "" ? $newPhoto : $userPhoto;
    if ($editId) {
        $ok = updateUser($editId, $userName, $userUsername, $userEmail,
            $userPhone, $userRole, $userDepartment, $userStatus, $photo);
        if ($ok && $userPassword !== "") {
            $ok = updatePassword($editId, password_hash($userPassword, PASSWORD_DEFAULT));
        }
    } else {
        $ok = addUser($userName, $userUsername, $userEmail, $userPhone,
            password_hash($userPassword, PASSWORD_DEFAULT), $userRole,
            $userDepartment, $userStatus, $photo);
    }
    if ($ok) {
        if ($newPhoto !== "") { deleteUpload($userPhoto); }
        addAuditLog($_SESSION["LoggedInUsername"], $editId ? "update" : "create",
            "User: " . $userUsername);
        if ($editId === (int) $_SESSION["LoggedInId"]) {
            $_SESSION["LoggedInUsername"] = $userUsername;
        }
        redirectWithMessage("manage-users.php", $editId ? "User updated." : "User added.");
    }
    deleteUpload($newPhoto);
    $errors["Form"] = "Could not save the user.";
}
require __DIR__ . "/../View/manage-users.php";
