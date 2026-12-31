<?php
require_once __DIR__ . "/../Model/Json.php";
require_once __DIR__ . "/../Model/Session.php";
require_once __DIR__ . "/../Model/Remember.php";
require_once __DIR__ . "/../Model/Input.php";
require_once __DIR__ . "/../Model/Login.php";

Session::start();

if (Session::isLoggedIn()) {
    Json::redirect("dashboard1.php");
}

$userType = "";
$name = "";
$nid = "";
$remember = false;
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userType = Input::post("UserType");
    $name = Input::post("Name");
    $nid = Input::post("Nid");
    $remember = Input::post("Remember") === "1";

    if (isset(Login::$otherLogins[$userType])) {
        Json::redirect(Login::$otherLogins[$userType]);
    }

    if (!Session::csrfValid(Input::post("Csrf"))) {
        $errors["Form"] = "Your session expired. Please try again.";
    }

    if (!in_array($userType, Login::$userTypes, true)) {
        $errors["UserType"] = "Please select your user type.";
    }

    if (Input::length($name) < 2) {
        $errors["Name"] = "Please enter your full name.";
    } elseif (!preg_match('/^[A-Za-z\x{0980}-\x{09FF} .\'-]+$/u', $name)) {
        $errors["Name"] = "Name can only contain letters and spaces.";
    }

    $validNidLengths = [10, 13, 17];
    if ($nid === "") {
        $errors["Nid"] = "Please enter your NID number.";
    } elseif (!preg_match('/^[0-9]+$/', $nid)) {
        $errors["Nid"] = "NID can only contain digits.";
    } elseif (!in_array(strlen($nid), $validNidLengths, true)) {
        $errors["Nid"] = "NID must be " . implode(", ", $validNidLengths) . " digits.";
    }

    $account = null;
    if (empty($errors)) {
        $account = Citizen::authenticate($name, $nid);
        if (!$account) {
            $errors["Form"] = "Wrong name or NID, or the account is not registered.";
        }
    }

    Json::fail($errors);

    if (empty($errors)) {
        $login = new Login($userType, $name);
        Session::login($account);
        if ($remember) {
            Remember::save($login->name, $login->userType);
        } else {
            Remember::clear();
        }
        Json::redirect("dashboard1.php");
    }
} else {
    $saved = Remember::read();
    if ($saved !== null) {
        $name = $saved["name"];
        $userType = $saved["userType"];
        $remember = true;
    }
}

$loginMessage = Session::pullFlash("loginMessage") ?? "";
$csrfToken = Session::csrfToken();

require __DIR__ . "/../View/login1.php";
