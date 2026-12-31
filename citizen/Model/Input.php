<?php
class Input {
    public static function post($key) {
        return (isset($_POST[$key]) && is_string($_POST[$key])) ? trim($_POST[$key]) : "";
    }

    public static function get($key, $default = "") {
        return (isset($_GET[$key]) && is_string($_GET[$key])) ? trim($_GET[$key]) : $default;
    }

    public static function length($text) {
        $count = preg_match_all('/./us', $text);
        return $count === false ? 0 : $count;
    }

    public static function cut($text, $max) {
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if ($chars === false) {
            return "";
        }
        return implode("", array_slice($chars, 0, $max));
    }
}
