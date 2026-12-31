<?php
require_once __DIR__ . "/Database.php";

function officerCodeExists($officerCode) {
    global $conn;
    $stmt = $conn->prepare("SELECT user_id FROM officers WHERE officer_code = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $officerCode);
    return recordExists($stmt);
}

function emailExists($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $email);
    return recordExists($stmt);
}

function recordExists($stmt) {
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    $exists = $result && $result->num_rows > 0;
    $stmt->close();
    return $exists;
}

function registerOfficer($name, $email, $phone, $hash, $department,
    $officerCode, $dob, $gender, $designation, $address, $idCard) {
    global $conn;
    $username = strtolower(str_replace("-", "_", $officerCode));
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "INSERT INTO users (name, username, email, phone, password_hash, role, department_id)
         VALUES (?, ?, ?, ?, ?, 'officer', ?)"
    );
    if (!$stmt) { $conn->rollback(); return false; }
    $stmt->bind_param("sssssi", $name, $username, $email, $phone, $hash, $department);
    if (!$stmt->execute()) { $stmt->close(); $conn->rollback(); return false; }
    $userId = $conn->insert_id;
    $stmt->close();

    $stmt = $conn->prepare(
        "INSERT INTO officers (user_id, officer_code, dob, gender,
         designation, address, id_card) VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) { $conn->rollback(); return false; }
    $stmt->bind_param("issssss", $userId, $officerCode, $dob, $gender,
        $designation, $address, $idCard);
    if (!$stmt->execute()) { $stmt->close(); $conn->rollback(); return false; }
    $stmt->close();

    $conn->commit();
    return true;
}

function authenticateOfficer($officerCode, $password) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT u.id, u.name, u.username, u.password_hash, o.officer_code
         FROM users u JOIN officers o ON o.user_id = u.id
         WHERE o.officer_code = ? AND u.role = 'officer' AND u.status = 'active'"
    );
    if (!$stmt) { return null; }
    $stmt->bind_param("s", $officerCode);
    if (!$stmt->execute()) { $stmt->close(); return null; }
    $result = $stmt->get_result();
    $officer = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    if ($officer && password_verify($password, $officer["password_hash"])) {
        return $officer;
    }
    return null;
}

function getOfficer($id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, name, department_id FROM users
         WHERE id = ? AND role = 'officer' AND status = 'active'"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) { databaseError(); }
    $officer = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $officer;
}

function getDepartments() {
    global $conn;
    $result = $conn->query("SELECT id, name FROM departments WHERE status = 'active' ORDER BY id");
    if (!$result) { databaseError(); }
    return array_column($result->fetch_all(MYSQLI_ASSOC), "name", "id");
}

function departmentName($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT name FROM departments WHERE id = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) { databaseError(); }
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row["name"] ?? "";
}
