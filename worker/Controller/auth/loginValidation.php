<?php
require_once __DIR__ . "/../../auth.php";
postOnly();
require_once __DIR__ . "/../../Model/Authentication.php";

$workerLogin = textInput($_POST, "workerid");
$password = $_POST["password"] ?? "";
$departmentId = (int) textInput($_POST, "department");
$errors = [];

if ($workerLogin === "") {
    $errors["workerid"] = "Worker ID or email is required.";
}
if (!is_string($password) || $password === "") {
    $errors["password"] = "Password is required.";
}
if ($departmentId <= 0) {
    $errors["department"] = "Select your department.";
}

if (empty($errors)) {
    $account = authenticateWorker($workerLogin, $password, $departmentId);
    if (!$account) {
        $errors["form"] = "Wrong worker ID, password or department.";
    }
}

if (!empty($errors)) {
    $_SESSION["LoginErrors"] = $errors;
    $_SESSION["LoginWorker"] = $workerLogin;
    $_SESSION["LoginDepartment"] = $departmentId;
    header("Location: ../../View/auth/login.php");
    exit;
}

session_regenerate_id(true);
$_SESSION = [];
$_SESSION["LoggedInId"] = $account["id"];
$_SESSION["LoggedInUsername"] = $account["username"];

if (isset($_POST["remember"])) {
    setcookie("RememberedWorker", $account["worker_id"],
        time() + 86400 * 7, $projectPath, "", false, true);
} else {
    setcookie("RememberedWorker", "", time() - 3600, $projectPath, "", false, true);
}
header("Location: ../../View/field_worker/dashboard.php");
exit;
