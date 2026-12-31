<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Setting.php";
require_once __DIR__ . "/../Model/AuditLog.php";
require_once __DIR__ . "/../Model/Invite.php";
require_once __DIR__ . "/uploader.php";

$referralCode = strtoupper(textInput($_POST, "ReferralCode"));
if ($referralCode === "" && getSettings()["allow_registration"] !== "yes") {
    $_SESSION["LoginError"] = "Registration is closed at the moment.";
    header("Location: ../View/login.php");
    exit;
}
$userName = textInput($_POST, "UserName");
$userUsername = textInput($_POST, "UserUsername");
$userEmail = textInput($_POST, "UserEmail");
$userPhone = textInput($_POST, "UserPhone");
$userPassword = $_POST["UserPassword"] ?? "";
$errors = [];

if (mb_strlen($userName) > 100 ||
    !preg_match("/^[\\p{L}\\p{M} .'-]+$/u", $userName)) {
    $errors["UserName"] = "Enter a valid name (letters, spaces, . ' and -).";
}
if (!preg_match("/^[A-Za-z0-9_]{3,50}$/", $userUsername)) {
    $errors["UserUsername"] = "Use 3–50 letters, numbers or underscores.";
} elseif (usernameExists($userUsername)) {
    $errors["UserUsername"] = "Username already exists.";
}
if (strlen($userEmail) > 254 ||
    !filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
    $errors["UserEmail"] = "Enter a valid email address.";
} elseif (emailExists($userEmail)) {
    $errors["UserEmail"] = "Email already exists.";
}
if ($userPhone !== "" && !preg_match("/^\+?[0-9-]{6,19}$/", $userPhone)) {
    $errors["UserPhone"] = "Enter a valid phone number.";
}
if (!is_string($userPassword) || strlen($userPassword) < 6 ||
    strlen($userPassword) > 72 || strpos($userPassword, "\0") !== false) {
    $errors["UserPassword"] = "Use a password of 6–72 bytes.";
}
if ($referralCode !== "") {
    $codeError = inviteError($referralCode);
    if ($codeError !== "") { $errors["ReferralCode"] = $codeError; }
}
$extension = validateUpload("UserPhoto", $errors);

$uploadedName = "";
if (empty($errors) && $extension !== "") {
    $uploadedName = saveUpload("UserPhoto", $extension, $errors);
}
if (empty($errors)) {
    $hash = password_hash($userPassword, PASSWORD_DEFAULT);
    if ($referralCode !== "") {
        $ok = addInvitedAdmin($referralCode, $userName, $userUsername,
            $userEmail, $userPhone, $hash, $uploadedName);
        $logText = "Registered as admin, referred by " .
            (getInvite($referralCode)["creator"] ?? "");
    } else {
        $ok = addUser($userName, $userUsername, $userEmail, $userPhone, $hash,
            "citizen", null, "active", $uploadedName);
        $logText = "Registered a citizen account";
    }
    if ($ok) {
        addAuditLog($userUsername, "create", $logText);
        $_SESSION["LoginRole"] = $referralCode !== "" ? "admin" : "citizen";
        $_SESSION["LoginMessage"] = "Registration successful. Please log in.";
        header("Location: ../View/login.php");
        exit;
    }
    deleteUpload($uploadedName);
    $errors["Form"] = "Could not save. Check the username and referral code.";
}
require __DIR__ . "/../View/register.php";
