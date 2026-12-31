<?php
require_once __DIR__ . "/Json.php";
require_once __DIR__ . "/Database.php";

class Citizen {
    public static function nidExists($nid) {
        return count(Database::select(
            "SELECT user_id FROM citizens WHERE nid_hash = ?",
            "s", [hash("sha256", $nid)]
        )) > 0;
    }

    public static function register($registration, $nid) {
        $nidHash = hash("sha256", $nid);
        Database::begin();
        $userId = Database::insert(
            "INSERT INTO users (name, username, password_hash, role) VALUES (?, ?, ?, 'citizen')",
            "sss", [
                $registration->name,
                "citizen_" . substr($nidHash, 0, 12),
                password_hash($nid, PASSWORD_DEFAULT)
            ]
        );
        $saved = $userId && Database::insert(
            "INSERT INTO citizens (user_id, nid_hash, division, district, upazila)
             VALUES (?, ?, ?, ?, ?)",
            "issss", [
                $userId, $nidHash, $registration->division,
                $registration->district, $registration->upazila
            ]
        );
        if ($saved) {
            return Database::commit();
        }
        Database::rollback();
        return false;
    }

    public static function authenticate($name, $nid) {
        $rows = Database::select(
            "SELECT users.id, users.username FROM users
             JOIN citizens ON citizens.user_id = users.id
             WHERE users.name = ? AND citizens.nid_hash = ?
             AND users.role = 'citizen' AND users.status = 'active'",
            "ss", [$name, hash("sha256", $nid)]
        );
        return $rows[0] ?? null;
    }

    public static function find($id) {
        $rows = Database::select(
            "SELECT users.id, users.name, 'Citizen' AS userType,
             citizens.district, citizens.upazila
             FROM users LEFT JOIN citizens ON citizens.user_id = users.id
             WHERE users.id = ? AND users.role = 'citizen' AND users.status = 'active'",
            "i", [$id]
        );
        return $rows[0] ?? null;
    }

    public static function area($citizen) {
        return $citizen["upazila"] ? $citizen["upazila"] . ", " . $citizen["district"] : "";
    }
}
