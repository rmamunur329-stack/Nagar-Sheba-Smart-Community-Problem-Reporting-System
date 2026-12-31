<?php
require_once __DIR__ . "/Database.php";

function authenticateUser($username, $password, $role) {
    $result = selectRecords(
        "SELECT id, username, password_hash, role FROM users
         WHERE username = ? AND role = ? AND status = 'active'",
        "ss", [$username, $role]
    );
    $account = $result->fetch_assoc();
    if ($account && password_verify($password, $account["password_hash"])) {
        return $account;
    }
    return null;
}
