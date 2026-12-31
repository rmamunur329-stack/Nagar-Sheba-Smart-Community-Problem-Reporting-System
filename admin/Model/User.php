<?php
require_once __DIR__ . "/Database.php";

function getRoles() {
    return [
        "citizen" => "Citizen",
        "officer" => "Department Officer",
        "worker" => "Field Worker",
        "admin" => "Administrator"
    ];
}

function roleName($role) {
    return getRoles()[$role] ?? $role;
}

function roleNeedsDepartment($role) {
    return in_array($role, ["officer", "worker"], true);
}

function getUsers($search = "", $role = "") {
    $pattern = "%" . $search . "%";
    return selectRecords(
        "SELECT users.id, users.name, users.username, users.email, users.phone,
            users.role, users.status, users.photo,
            departments.name AS department
         FROM users LEFT JOIN departments ON departments.id = users.department_id
         WHERE (users.name LIKE ? OR users.username LIKE ? OR users.email LIKE ?)
            AND (? = '' OR users.role = ?)
         ORDER BY users.id",
        "sssss", [$pattern, $pattern, $pattern, $role, $role]
    );
}

function getUser($id) {
    $result = selectRecords(
        "SELECT id, name, username, email, phone, role, department_id,
            status, photo FROM users WHERE id = ?", "i", [$id]
    );
    return $result->fetch_assoc();
}

function usernameExists($username, $exceptId = 0) {
    $result = selectRecords(
        "SELECT id FROM users WHERE username = ? AND id <> ?",
        "si", [$username, $exceptId]
    );
    return $result->num_rows > 0;
}

function emailExists($email, $exceptId = 0) {
    $result = selectRecords(
        "SELECT id FROM users WHERE email = ? AND id <> ?",
        "si", [$email, $exceptId]
    );
    return $result->num_rows > 0;
}

function addUser($name, $username, $email, $phone, $hash, $role,
    $departmentId, $status, $photo) {
    return changeRecord(
        "INSERT INTO users (name, username, email, phone, password_hash,
            role, department_id, status, photo)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
        "ssssssiss", [$name, $username, $email === "" ? null : $email, $phone, $hash, $role,
            $departmentId, $status, $photo]
    );
}

function updateUser($id, $name, $username, $email, $phone, $role,
    $departmentId, $status, $photo) {
    return changeRecord(
        "UPDATE users SET name = ?, username = ?, email = ?, phone = ?,
            role = ?, department_id = ?, status = ?, photo = ? WHERE id = ?",
        "sssssissi", [$name, $username, $email === "" ? null : $email, $phone, $role,
            $departmentId, $status, $photo, $id]
    );
}

function updatePassword($id, $hash) {
    return changeRecord("UPDATE users SET password_hash = ? WHERE id = ?",
        "si", [$hash, $id]);
}

function deleteUser($id) {
    return changeRecord("DELETE FROM users WHERE id = ?", "i", [$id]);
}
