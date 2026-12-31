<?php
class Database {
    private static $conn = null;

    private static function connect() {
        if (self::$conn === null) {
            mysqli_report(MYSQLI_REPORT_OFF);
            $conn = new mysqli("localhost", "root", "", "nagar_sheba_db");
            if ($conn->connect_error) {
                self::stop("Database connection failed.");
            }
            $conn->set_charset("utf8mb4");
            $conn->query("SET time_zone = '+06:00'");
            self::$conn = $conn;
        }
        return self::$conn;
    }

    private static function stop($message) {
        if (Json::isAjax()) {
            Json::send(["success" => false, "errors" => ["Form" => $message]], 500);
        }
        http_response_code(500);
        die($message);
    }

    public static function select($sql, $types = "", $values = []) {
        $stmt = self::connect()->prepare($sql);
        if (!$stmt) {
            self::stop("Database operation failed.");
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$values);
        }
        if (!$stmt->execute()) {
            self::stop("Database operation failed.");
        }
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public static function insert($sql, $types, $values) {
        $stmt = self::connect()->prepare($sql);
        if (!$stmt) {
            return 0;
        }
        $stmt->bind_param($types, ...$values);
        $id = $stmt->execute() ? ($stmt->insert_id ?: $stmt->affected_rows) : 0;
        $stmt->close();
        return $id;
    }

    public static function begin() {
        self::connect()->begin_transaction();
    }

    public static function commit() {
        return self::connect()->commit();
    }

    public static function rollback() {
        self::connect()->rollback();
    }
}
