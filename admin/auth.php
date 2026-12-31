<?php
date_default_timezone_set("Asia/Dhaka");
require_once __DIR__ . "/Model/User.php";

function getDashboards() {
    return [
        "admin" => "../View/dashboard.php",
        "citizen" => "../../citizen/Controller/dashboard1.php",
        "officer" => "../../officer/View/officer-dashboard.php",
        "worker" => "../../worker/View/field_worker/dashboard.php"
    ];
}

function projectPath() {
    $folder = realpath(dirname(__DIR__));
    $script = realpath($_SERVER["SCRIPT_FILENAME"]);
    $insideProject = strlen($script) - strlen($folder);
    $url = trim(substr($_SERVER["SCRIPT_NAME"], 0, -$insideProject), "/");
    if ($url === "") { return "/"; }
    return "/" . str_replace("%2F", "/", rawurlencode($url)) . "/";
}

session_name("NagarShebaSession");
session_set_cookie_params([
    "path" => projectPath(),
    "httponly" => true, "samesite" => "Lax"
]);
session_start();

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

function currentAccount() {
    if (!isset($_SESSION["LoggedInId"])) { return null; }
    $account = getUser($_SESSION["LoggedInId"]);
    return $account && $account["status"] === "active" ? $account : null;
}

function isAdmin() {
    $account = currentAccount();
    return $account && $account["role"] === "admin";
}

function requireLogin() {
    if (!currentAccount()) {
        if (isset($_SESSION["LoggedInId"])) {
            session_unset();
            $_SESSION["LoginError"] = "This account is blocked or no longer exists.";
        }
        header("Location: " . projectPath() .
            rawurlencode(basename(__DIR__)) . "/View/login.php");
        exit;
    }
    header("Cache-Control: no-store");
}

function requireRole($role) {
    requireLogin();
    if (currentAccount()["role"] !== $role) {
        http_response_code(403);
        die("Access denied.");
    }
}

function requireAdmin() {
    requireRole("admin");
}

function requireAdminJSON() {
    header("Content-Type: application/json; charset=UTF-8");
    header("Cache-Control: no-store");
    if (!isAdmin()) {
        http_response_code(403);
        echo json_encode(["error" => "Access denied."]);
        exit;
    }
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

function idInput($source, $key) {
    $id = filter_var($source[$key] ?? 0, FILTER_VALIDATE_INT);
    return $id && $id > 0 ? $id : 0;
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function hasUpload($uploadedName) {
    return $uploadedName !== "" &&
        is_file(__DIR__ . "/uploads/" . basename($uploadedName));
}

function redirectWithMessage($page, $message) {
    $_SESSION["PageMessage"] = $message;
    header("Location: ../View/" . $page);
    exit;
}
