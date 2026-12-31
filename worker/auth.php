<?php
require_once __DIR__ . "/Model/Worker.php";
date_default_timezone_set("Asia/Dhaka");

function projectPath() {
    $folder = realpath(dirname(__DIR__));
    $script = realpath($_SERVER["SCRIPT_FILENAME"]);
    $insideProject = strlen($script) - strlen($folder);
    $url = trim(substr($_SERVER["SCRIPT_NAME"], 0, -$insideProject), "/");
    if ($url === "") { return "/"; }
    return "/" . str_replace("%2F", "/", rawurlencode($url)) . "/";
}

$projectPath = projectPath();

session_name("NagarShebaSession");
session_set_cookie_params([
    "path" => $projectPath,
    "httponly" => true, "samesite" => "Lax"
]);
session_start();

function csrfToken() {
    if (!isset($_SESSION["CsrfToken"])) {
        $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["CsrfToken"];
}

function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        die("POST required.");
    }
    $token = $_POST["csrf"] ?? "";
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        die("Invalid form request. Reload the page and try again.");
    }
}

function isWorker() {
    return isset($_SESSION["LoggedInId"]) && getWorker($_SESSION["LoggedInId"]) !== null;
}

function requireWorker() {
    if (!isWorker()) {
        header("Location: ../../View/auth/login.php");
        exit;
    }
    header("Cache-Control: no-store");
}

function requireWorkerJson() {
    header("Content-Type: application/json; charset=UTF-8");
    header("Cache-Control: no-store");
    if (!isWorker()) {
        http_response_code(403);
        echo json_encode(["error" => "Please log in."]);
        exit;
    }
}

function textInput($source, $key) {
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function showDate($date) {
    return date("d-m-Y", strtotime($date));
}

function showStatus($status) {
    return '<span class="status ' . e(str_replace(" ", "", $status)) . '">' . e($status) . '</span>';
}

function showPriority($priority) {
    return '<span class="' . e($priority) . '">' . e($priority) . '</span>';
}
