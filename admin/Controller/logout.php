<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/AuditLog.php";
if (isset($_SESSION["LoggedInId"])) {
    addAuditLog($_SESSION["LoggedInUsername"], "logout", "Logged out");
}
session_unset();
setcookie(session_name(), "", time() - 3600, projectPath());
session_destroy();
header("Location: ../View/login.php");
exit;
