<?php
require_once __DIR__ . "/Database.php";

function getCategories($search = "") {
    $pattern = "%" . $search . "%";
    return selectRecords(
        "SELECT categories.id, categories.name, categories.description,
            categories.icon, categories.status, departments.name AS department,
            (SELECT COUNT(*) FROM reports
             WHERE reports.category_id = categories.id) AS reports
         FROM categories JOIN departments
            ON departments.id = categories.department_id
         WHERE categories.name LIKE ? OR departments.name LIKE ?
         ORDER BY categories.name", "ss", [$pattern, $pattern]
    );
}

function getCategory($id) {
    $result = selectRecords(
        "SELECT id, name, department_id, description, icon, status
         FROM categories WHERE id = ?", "i", [$id]
    );
    return $result->fetch_assoc();
}

function categoryNameExists($name, $exceptId = 0) {
    $result = selectRecords(
        "SELECT id FROM categories WHERE name = ? AND id <> ?",
        "si", [$name, $exceptId]
    );
    return $result->num_rows > 0;
}

function addCategory($name, $departmentId, $description, $icon, $status) {
    return changeRecord(
        "INSERT INTO categories (name, department_id, description, icon, status)
         VALUES (?, ?, ?, ?, ?)",
        "sisss", [$name, $departmentId, $description, $icon, $status]
    );
}

function updateCategory($id, $name, $departmentId, $description, $icon, $status) {
    return changeRecord(
        "UPDATE categories SET name = ?, department_id = ?, description = ?,
            icon = ?, status = ? WHERE id = ?",
        "sisssi", [$name, $departmentId, $description, $icon, $status, $id]
    );
}

function deleteCategory($id) {
    return changeRecord("DELETE FROM categories WHERE id = ?", "i", [$id]);
}
