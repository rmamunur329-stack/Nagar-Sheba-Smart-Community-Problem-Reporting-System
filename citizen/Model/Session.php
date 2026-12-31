<?php
require_once __DIR__ . "/Json.php";
require_once __DIR__ . "/Citizen.php";
require_once __DIR__ . "/Setting.php";
date_default_timezone_set("Asia/Dhaka");

class Session {
    const IDLE_LIMIT = 1800;

    public static function projectPath() {
        $folder = realpath(dirname(__DIR__, 2));
        $script = realpath($_SERVER["SCRIPT_FILENAME"]);
        $insideProject = strlen($script) - strlen($folder);
        $url = trim(substr($_SERVER["SCRIPT_NAME"], 0, -$insideProject), "/");
        if ($url === "") { return "/"; }
        return "/" . str_replace("%2F", "/", rawurlencode($url)) . "/";
    }

    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_name("NagarShebaSession");
            session_set_cookie_params([
                "lifetime" => 0,
                "path"     => self::projectPath(),
                "httponly" => true,
                "samesite" => "Lax"
            ]);
            session_start();
        }
        if (isset($_SESSION["lastActivity"]) && time() - $_SESSION["lastActivity"] > self::IDLE_LIMIT) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
        $_SESSION["lastActivity"] = time();
        self::checkMaintenance();
    }

    private static function checkMaintenance() {
        if (!Setting::isOn("maintenance_mode", "no")) {
            return;
        }
        $message = "Nagar Sheba is under maintenance. Please come back later.";
        if (Json::isAjax()) {
            Json::send(["success" => false, "errors" => ["Form" => $message]], 503);
        }
        http_response_code(503);
        die($message);
    }

    public static function login($account) {
        self::start();
        session_regenerate_id(true);
        $_SESSION = ["lastActivity" => time()];
        $_SESSION["LoggedInId"] = $account["id"];
        $_SESSION["LoggedInUsername"] = $account["username"];
    }

    public static function isLoggedIn() {
        return self::user() !== null;
    }

    public static function user() {
        self::start();
        return isset($_SESSION["LoggedInId"]) ? Citizen::find($_SESSION["LoggedInId"]) : null;
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            if (Json::isAjax()) {
                Json::send([
                    "success"  => false,
                    "errors"   => ["Form" => "Your session has ended. Please log in again."],
                    "redirect" => "login1.php"
                ], 401);
            }
            header("Location: login1.php");
            exit;
        }
        header("Cache-Control: no-store, no-cache, must-revalidate");
    }

    public static function logout() {
        self::start();
        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(), "", [
            "expires"  => time() - 3600,
            "path"     => $params["path"],
            "httponly" => true,
            "samesite" => "Lax"
        ]);
        session_destroy();
    }

    public static function csrfToken() {
        self::start();
        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf"];
    }

    public static function csrfValid($token) {
        self::start();
        return !empty($_SESSION["csrf"]) && hash_equals($_SESSION["csrf"], (string) $token);
    }

    public static function setFlash($key, $value) {
        self::start();
        $_SESSION["flash"][$key] = $value;
    }

    public static function pullFlash($key) {
        self::start();
        $value = $_SESSION["flash"][$key] ?? null;
        unset($_SESSION["flash"][$key]);
        return $value;
    }
}
