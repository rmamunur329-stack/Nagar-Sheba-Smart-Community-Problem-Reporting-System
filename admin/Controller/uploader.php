<?php
function validateUpload($fieldName, &$errors) {
    $photo = $_FILES[$fieldName] ?? null;
    if ($photo === null || $photo["error"] === UPLOAD_ERR_NO_FILE) { return ""; }
    if ($photo["error"] === UPLOAD_ERR_INI_SIZE) {
        $errors[$fieldName] = "Maximum size is 2 MB.";
        return "";
    }
    if ($photo["error"] !== UPLOAD_ERR_OK ||
        !is_string($photo["tmp_name"]) || !is_uploaded_file($photo["tmp_name"])) {
        $errors[$fieldName] = "Upload failed.";
        return "";
    }
    if ($photo["size"] > 2 * 1024 * 1024) {
        $errors[$fieldName] = "Maximum size is 2 MB.";
        return "";
    }
    $type = mime_content_type($photo["tmp_name"]);
    if ($type === "image/jpeg") { return ".jpg"; }
    if ($type === "image/png") { return ".png"; }
    $errors[$fieldName] = "Only JPG or PNG allowed.";
    return "";
}

function saveUpload($fieldName, $extension, &$errors) {
    $uploadedName = bin2hex(random_bytes(16)) . $extension;
    $destination = __DIR__ . "/../uploads/" . $uploadedName;
    if (!move_uploaded_file($_FILES[$fieldName]["tmp_name"], $destination)) {
        $errors[$fieldName] = "Could not save the file.";
        return "";
    }
    return $uploadedName;
}

function deleteUpload($uploadedName) {
    $path = __DIR__ . "/../uploads/" . basename($uploadedName);
    if ($uploadedName !== "" && is_file($path)) { unlink($path); }
}
