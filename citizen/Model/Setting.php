<?php
require_once __DIR__ . "/Json.php";
require_once __DIR__ . "/Database.php";

class Setting {
    public static function isOn($key, $default) {
        $rows = Database::select(
            "SELECT setting_value FROM settings WHERE setting_key = ?", "s", [$key]
        );
        return ($rows[0]["setting_value"] ?? $default) === "yes";
    }
}
