<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Setting.php";
require_once __DIR__ . "/../Model/AuditLog.php";
require_once __DIR__ . "/uploader.php";

$oldLogo = getSettings()["logo"];
$settings = [
    "site_name" => textInput($_POST, "SiteName"),
    "contact_email" => textInput($_POST, "ContactEmail"),
    "contact_phone" => textInput($_POST, "ContactPhone"),
    "address" => textInput($_POST, "Address"),
    "allow_registration" => isset($_POST["AllowRegistration"]) ? "yes" : "no",
    "maintenance_mode" => isset($_POST["MaintenanceMode"]) ? "yes" : "no",
    "logo" => $oldLogo
];
$errors = [];

if ($settings["site_name"] === "" || mb_strlen($settings["site_name"]) > 100) {
    $errors["SiteName"] = "Enter a site name (up to 100 characters).";
}
if (strlen($settings["contact_email"]) > 254 ||
    !filter_var($settings["contact_email"], FILTER_VALIDATE_EMAIL)) {
    $errors["ContactEmail"] = "Enter a valid email address.";
}
if ($settings["contact_phone"] !== "" &&
    !preg_match("/^\+?[0-9-]{6,19}$/", $settings["contact_phone"])) {
    $errors["ContactPhone"] = "Enter a valid phone number.";
}
if (mb_strlen($settings["address"]) > 255) {
    $errors["Address"] = "Address is too long.";
}
$extension = validateUpload("SiteLogo", $errors);

$newLogo = "";
if (empty($errors) && $extension !== "") {
    $newLogo = saveUpload("SiteLogo", $extension, $errors);
}
if (empty($errors)) {
    if ($newLogo !== "") { $settings["logo"] = $newLogo; }
    if (saveSettings($settings)) {
        if ($newLogo !== "") { deleteUpload($oldLogo); }
        addAuditLog($_SESSION["LoggedInUsername"], "update", "System settings");
        redirectWithMessage("system-settings.php", "Settings saved.");
    }
    deleteUpload($newLogo);
    $settings["logo"] = $oldLogo;
    $errors["Form"] = "Could not save the settings.";
}
require __DIR__ . "/../View/system-settings.php";
