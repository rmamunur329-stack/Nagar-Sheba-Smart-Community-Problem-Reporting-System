<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Officer.php";

$officerId = strtoupper(textInput($_POST, "officerid"));
$password = $_POST["password"] ?? "";

$lockedUntil = $_SESSION["LoginLockedUntil"] ?? 0;
if (time() < $lockedUntil) {
    $_SESSION["LoginError"] = "Too many wrong attempts. Try again in " .
        ($lockedUntil - time()) . " seconds.";
    $_SESSION["LoginOfficerId"] = $officerId;
    header("Location: ../View/officer-login.php");
    exit;
}

$officer = null;
if ($officerId !== "" && is_string($password) && $password !== "") {
    $officer = authenticateOfficer($officerId, $password);
}

if (!$officer) {
    $attempts = ($_SESSION["LoginAttempts"] ?? 0) + 1;
    $_SESSION["LoginAttempts"] = $attempts;
    if ($attempts >= 3) {
        $_SESSION["LoginLockedUntil"] = time() + 30;
        $_SESSION["LoginAttempts"] = 0;
        $_SESSION["LoginError"] = "Wrong Officer ID or password. Locked for 30 seconds.";
    } else {
        $_SESSION["LoginError"] = "Wrong Officer ID or password. Attempts left: " . (3 - $attempts);
    }
    $_SESSION["LoginOfficerId"] = $officerId;
    header("Location: ../View/officer-login.php");
    exit;
}

session_regenerate_id(true);
$_SESSION = [];
$_SESSION["LoggedInId"] = $officer["id"];
$_SESSION["LoggedInUsername"] = $officer["username"];

if (isset($_POST["remember"])) {
    setcookie("RememberedOfficerId", $officer["officer_code"], [
        "expires" => time() + 86400 * 7, "path" => APP_PATH,
        "httponly" => true, "samesite" => "Lax"
    ]);
} else {
    setcookie("RememberedOfficerId", "", [
        "expires" => time() - 3600, "path" => APP_PATH,
        "httponly" => true, "samesite" => "Lax"
    ]);
}
header("Location: ../View/officer-dashboard.php");
exit;
