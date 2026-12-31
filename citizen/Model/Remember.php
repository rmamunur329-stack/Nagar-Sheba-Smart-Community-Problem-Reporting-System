<?php
require_once __DIR__ . "/Login.php";

class Remember {
    const DAYS = 30;

    private static function options($expires) {
        return [
            "expires"  => $expires,
            "path"     => "/",
            "httponly" => true,
            "samesite" => "Lax"
        ];
    }

    public static function save($name, $userType) {
        $expires = time() + self::DAYS * 24 * 60 * 60;
        setcookie("ns_name", $name, self::options($expires));
        setcookie("ns_type", $userType, self::options($expires));
    }

    public static function clear() {
        setcookie("ns_name", "", self::options(time() - 3600));
        setcookie("ns_type", "", self::options(time() - 3600));
    }

    public static function read() {
        $name = (isset($_COOKIE["ns_name"]) && is_string($_COOKIE["ns_name"])) ? trim($_COOKIE["ns_name"]) : "";
        $type = (isset($_COOKIE["ns_type"]) && is_string($_COOKIE["ns_type"])) ? trim($_COOKIE["ns_type"]) : "";
        if ($name === "" || strlen($name) > 100
            || !preg_match('/^[A-Za-z\x{0980}-\x{09FF} .\'-]+$/u', $name)
            || !in_array($type, Login::$userTypes, true)) {
            return null;
        }
        return ["name" => $name, "userType" => $type];
    }
}
