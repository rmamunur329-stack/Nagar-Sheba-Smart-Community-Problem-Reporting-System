<?php
require_once __DIR__ . "/Database.php";

function getSettings() {
    $settings = ["site_name" => "Nagar Sheba", "contact_email" => "",
        "contact_phone" => "", "address" => "", "allow_registration" => "yes",
        "maintenance_mode" => "no", "logo" => ""];
    $result = selectRecords("SELECT setting_key, setting_value FROM settings");
    while ($row = $result->fetch_assoc()) {
        $settings[$row["setting_key"]] = $row["setting_value"];
    }
    return $settings;
}

function saveSettings($settings) {
    global $conn;
    $conn->begin_transaction();
    foreach ($settings as $key => $value) {
        $ok = changeRecord(
            "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)",
            "ss", [$key, $value]
        );
        if (!$ok) {
            $conn->rollback();
            return false;
        }
    }
    return $conn->commit();
}
