<?php
class Json {
    public static function isAjax() {
        return isset($_SERVER["HTTP_X_REQUESTED_WITH"])
            && $_SERVER["HTTP_X_REQUESTED_WITH"] === "XMLHttpRequest";
    }

    public static function send($data, $status = 200) {
        http_response_code($status);
        header("Content-Type: application/json; charset=utf-8");
        header("Cache-Control: no-store");
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function fail($errors) {
        if (!empty($errors) && self::isAjax()) {
            self::send(["success" => false, "errors" => $errors], 422);
        }
    }

    public static function redirect($url) {
        if (self::isAjax()) {
            self::send(["success" => true, "redirect" => $url]);
        }
        header("Location: " . $url);
        exit;
    }
}
