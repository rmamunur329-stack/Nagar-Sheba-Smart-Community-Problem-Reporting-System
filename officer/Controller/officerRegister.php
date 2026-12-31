<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Officer.php";

$fullname = textInput($_POST, "fullname");
$officerId = strtoupper(textInput($_POST, "officerid"));
$email = textInput($_POST, "email");
$phone = textInput($_POST, "phone");
$dob = textInput($_POST, "dob");
$gender = textInput($_POST, "gender");
$department = (int) textInput($_POST, "department");
$designation = textInput($_POST, "designation");
$address = textInput($_POST, "address");
$password = $_POST["password"] ?? "";
$confirm = $_POST["confirm"] ?? "";
$terms = isset($_POST["terms"]);
$errors = [];

if ($fullname === "") {
    $errors["fullname"] = "Full name is required.";
} elseif (mb_strlen($fullname) < 2 || mb_strlen($fullname) > 100 ||
    !preg_match("/^[\\p{L} .'-]+$/u", $fullname)) {
    $errors["fullname"] = "Use 2-100 letters, spaces, dot, ' or -.";
}

if ($officerId === "") {
    $errors["officerid"] = "Officer ID is required.";
} elseif (!preg_match("/^[A-Z0-9-]{3,20}$/", $officerId)) {
    $errors["officerid"] = "Use 3-20 letters, numbers or hyphens.";
}

if ($email === "") {
    $errors["email"] = "Official email is required.";
} elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Enter a valid email address.";
}

if ($phone === "") {
    $errors["phone"] = "Phone number is required.";
} elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
    $errors["phone"] = "Phone must be 11 digits and start with 01.";
}

$birthDate = DateTime::createFromFormat("Y-m-d", $dob);
if ($dob === "") {
    $errors["dob"] = "Please select your date of birth.";
} elseif (!$birthDate || $birthDate->format("Y-m-d") !== $dob) {
    $errors["dob"] = "Enter a valid date.";
} elseif ($birthDate > new DateTime("-18 years")) {
    $errors["dob"] = "An officer must be at least 18 years old.";
}

if (!in_array($gender, ["male", "female"], true)) {
    $errors["gender"] = "Please select your gender.";
}
if (!isset(getDepartments()[$department])) {
    $errors["department"] = "Please select a department.";
}
if (!in_array($designation, ["assistant", "senior", "chief"], true)) {
    $errors["designation"] = "Please select a designation.";
}
if (mb_strlen($address) > 255) {
    $errors["address"] = "Address is too long (max 255 characters).";
}

if (!is_string($password) || strlen($password) < 5 || strlen($password) > 72) {
    $errors["password"] = "Password needs 5-72 characters.";
} elseif (!preg_match("/[A-Z]/", $password)) {
    $errors["password"] = "Password needs an uppercase letter.";
} elseif (!preg_match("/[!@#$%^&*]/", $password)) {
    $errors["password"] = "Password needs at least one special character (!@#$%^&*).";
}
if (!is_string($confirm) || $password !== $confirm) {
    $errors["confirm"] = "Password and confirm password must match.";
}

if (!$terms) {
    $errors["terms"] = "You must confirm the information and agree to the terms.";
}

if (!isset($errors["officerid"]) && officerCodeExists($officerId)) {
    $errors["officerid"] = "This Officer ID is already registered.";
}
if (!isset($errors["email"]) && emailExists($email)) {
    $errors["email"] = "This email is already registered.";
}

$cardName = "";
$card = $_FILES["idcard"] ?? null;
if ($card === null || $card["error"] === UPLOAD_ERR_NO_FILE) {
    $errors["idcard"] = "Please upload your office ID card.";
} elseif ($card["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($card["tmp_name"])) {
    $errors["idcard"] = "Upload failed. Try again.";
} elseif ($card["size"] > 2 * 1024 * 1024) {
    $errors["idcard"] = "Maximum size is 2 MB.";
} else {
    $type = mime_content_type($card["tmp_name"]);
    if ($type === "image/jpeg") { $extension = ".jpg"; }
    elseif ($type === "image/png") { $extension = ".png"; }
    else { $errors["idcard"] = "Only JPG or PNG allowed."; }
}

if (empty($errors)) {
    $cardName = bin2hex(random_bytes(16)) . $extension;
    $destination = __DIR__ . "/../uploads/idcards/" . $cardName;
    if (!move_uploaded_file($card["tmp_name"], $destination)) {
        $errors["idcard"] = "Could not save the ID card.";
    }
}

if (empty($errors)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if (registerOfficer($fullname, $email, $phone, $hash, $department,
        $officerId, $dob, $gender, $designation, $address, $cardName)) {
        $_SESSION["LoginMessage"] = "Registration successful. Please log in.";
        header("Location: ../View/officer-login.php");
        exit;
    }
    unlink($destination);
    $errors["Form"] = "Could not save. Check the Officer ID and email.";
}

require __DIR__ . "/../View/officer-register.php";
