<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Authentication.php";
require_once __DIR__ . "/../Model/AuditLog.php";

$userUsername = textInput($_POST, "UserUsername");
$userPassword = $_POST["UserPassword"] ?? "";
$userRole = textInput($_POST, "UserRole");
$account = null;
if (is_string($userPassword)) {
    $account = authenticateUser($userUsername, $userPassword, $userRole);
}
if (!$account) {
    addAuditLog(mb_substr($userUsername, 0, 50), "login failed", "Wrong login attempt");
    $_SESSION["LoginError"] = "Wrong username, password or role.";
    $_SESSION["LoginUsername"] = $userUsername;
    $_SESSION["LoginRole"] = $userRole;
    header("Location: ../View/login.php");
    exit;
}

session_regenerate_id(true);
$_SESSION = [];
$_SESSION["LoggedInId"] = $account["id"];
$_SESSION["LoggedInUsername"] = $account["username"];
if (isset($_POST["RememberUsername"])) {
    setcookie("NagarShebaUsername", $account["username"],
        time() + 86400 * 7, projectPath(), "", false, true);
} else {
    setcookie("NagarShebaUsername", "", time() - 3600,
        projectPath(), "", false, true);
}
addAuditLog($account["username"], "login", "Logged in");
header("Location: " . getDashboards()[$account["role"]]);
exit;
