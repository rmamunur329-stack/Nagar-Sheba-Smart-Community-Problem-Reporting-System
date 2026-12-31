<?php
require_once __DIR__ . "/Model/Officer.php";
date_default_timezone_set("Asia/Dhaka");

function projectPath() {
    $folder = realpath(dirname(__DIR__));
    $script = realpath($_SERVER["SCRIPT_FILENAME"]);
    $insideProject = strlen($script) - strlen($folder);
    $url = trim(substr($_SERVER["SCRIPT_NAME"], 0, -$insideProject), "/");
    if ($url === "") { return "/"; }
    return "/" . str_replace("%2F", "/", rawurlencode($url)) . "/";
}

define("APP_PATH", projectPath());

session_name("NagarShebaSession");
session_set_cookie_params([
    "path" => APP_PATH,
    "httponly" => true,
    "samesite" => "Lax"
]);
session_start();

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Referrer-Policy: same-origin");

function csrfToken() {
    if (!isset($_SESSION["CsrfToken"])) {
        $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["CsrfToken"];
}

function checkCsrf() {
    $token = $_POST["csrf"] ?? "";
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        die("Invalid form request. Reload the page and try again.");
    }
}

function isOfficer() {
    $officer = isset($_SESSION["LoggedInId"]) ? getOfficer($_SESSION["LoggedInId"]) : null;
    if (!$officer) { return false; }
    $_SESSION["LoggedInName"] = $officer["name"];
    $_SESSION["Department"] = $officer["department_id"];
    return true;
}

function requireOfficer() {
    if (!isOfficer()) {
        header("Location: ../View/officer-login.php");
        exit;
    }
    header("Cache-Control: no-store");
}

function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("POST required.");
    }
    checkCsrf();
}

function textInput($source, $key) {
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function statusLabel($status) {
    $labels = [
        "pending" => "Pending",
        "info_needed" => "Need More Info",
        "rejected" => "Rejected",
        "accepted" => "Accepted",
        "assigned" => "Assigned",
        "in_progress" => "In Progress",
        "awaiting_verification" => "Awaiting Verification",
        "resolved" => "Resolved"
    ];
    return $labels[$status] ?? $status;
}

function statusClass($status) {
    $classes = [
        "pending" => "pending",
        "info_needed" => "pending",
        "rejected" => "rejected",
        "accepted" => "progress",
        "assigned" => "progress",
        "in_progress" => "progress",
        "awaiting_verification" => "verify",
        "resolved" => "resolved"
    ];
    return $classes[$status] ?? "";
}
