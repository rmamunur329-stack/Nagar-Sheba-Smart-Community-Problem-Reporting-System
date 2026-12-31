<?php
require_once __DIR__ . "/Database.php";

function getDepartments($search = "") {
    $pattern = "%" . $search . "%";
    return selectRecords(
        "SELECT id, name, email, phone, description, status,
            (SELECT COUNT(*) FROM categories
             WHERE categories.department_id = departments.id) AS categories,
            (SELECT COUNT(*) FROM users
             WHERE users.department_id = departments.id) AS staff
         FROM departments WHERE name LIKE ? ORDER BY name", "s", [$pattern]
    );
}

function getDepartment($id) {
    $result = selectRecords(
        "SELECT id, name, email, phone, description, status
         FROM departments WHERE id = ?", "i", [$id]
    );
    return $result->fetch_assoc();
}

function departmentNameExists($name, $exceptId = 0) {
    $result = selectRecords(
        "SELECT id FROM departments WHERE name = ? AND id <> ?",
        "si", [$name, $exceptId]
    );
    return $result->num_rows > 0;
}

function addDepartment($name, $email, $phone, $description, $status) {
    return changeRecord(
        "INSERT INTO departments (name, email, phone, description, status)
         VALUES (?, ?, ?, ?, ?)",
        "sssss", [$name, $email, $phone, $description, $status]
    );
}

function updateDepartment($id, $name, $email, $phone, $description, $status) {
    return changeRecord(
        "UPDATE departments SET name = ?, email = ?, phone = ?,
            description = ?, status = ? WHERE id = ?",
        "sssssi", [$name, $email, $phone, $description, $status, $id]
    );
}

function deleteDepartment($id) {
    return changeRecord("DELETE FROM departments WHERE id = ?", "i", [$id]);
}
