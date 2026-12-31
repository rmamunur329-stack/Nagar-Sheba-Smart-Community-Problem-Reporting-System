<?php
require_once __DIR__ . "/../../auth.php";
postOnly();
require_once __DIR__ . "/../../Model/Worker.php";

$name = textInput($_POST, "name");
$workerId = strtoupper(textInput($_POST, "workerid"));
$email = textInput($_POST, "email");
$phone = textInput($_POST, "phone");
$gender = textInput($_POST, "gender");
$departmentId = (int) textInput($_POST, "department");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmPassword"] ?? "";
$errors = [];

if ($name === "") {
    $errors["name"] = "Name is required.";
} elseif (strlen($name) > 100 || !preg_match("/^[\p{L}\p{M} .'-]+$/u", $name)) {
    $errors["name"] = "Only letters, spaces, dots, ' and - allowed.";
}
if (!preg_match("/^FW-[0-9]{3,6}$/", $workerId)) {
    $errors["workerid"] = "Enter a valid worker ID, like FW-210.";
} elseif (workerIdExists($workerId)) {
    $errors["workerid"] = "Worker ID already exists.";
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Enter a valid email address.";
} elseif (emailExists($email)) {
    $errors["email"] = "Email already exists.";
}
if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors["phone"] = "Enter a valid 11 digit phone number.";
}
if (!in_array($gender, ["male", "female", "other"], true)) {
    $errors["gender"] = "Select a gender.";
}
if (!departmentExists($departmentId)) {
    $errors["department"] = "Select a department.";
}
if (!is_string($password) || strlen($password) < 6 || strlen($password) > 72) {
    $errors["password"] = "Use 6 to 72 characters.";
} elseif ($password !== $confirmPassword) {
    $errors["confirmPassword"] = "Passwords do not match.";
}

if (empty($errors)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if (registerWorker($name, $workerId, $email, $phone, $gender, $departmentId, $hash)) {
        $_SESSION["LoginMessage"] = "Registration successful. Please log in.";
        header("Location: ../../View/auth/login.php");
        exit;
    }
    $errors["form"] = "Could not save. Check the worker ID and email.";
}
require __DIR__ . "/../../View/auth/register.php";
