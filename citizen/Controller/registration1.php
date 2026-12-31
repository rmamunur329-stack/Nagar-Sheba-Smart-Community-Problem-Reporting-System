<?php
require_once __DIR__ . "/../Model/Json.php";
require_once __DIR__ . "/../Model/Session.php";
require_once __DIR__ . "/../Model/Input.php";
require_once __DIR__ . "/../Model/Registration.php";
require_once __DIR__ . "/../Model/Location.php";
require_once __DIR__ . "/../Model/Login.php";

Session::start();

$divisions = Location::divisions();
$districts = Location::$districts;
$upazilas = Location::$upazilas;

$name = "";
$nid = "";
$division = "";
$district = "";
$upazila = "";
$userType = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = Input::post("Name");
    $nid = Input::post("Nid");
    $division = Input::post("Division");
    $district = Input::post("District");
    $upazila = Input::post("Upazila");
    $userType = Input::post("UserType");

    if (isset(Login::$otherRegistrations[$userType])) {
        Json::redirect(Login::$otherRegistrations[$userType]);
    }

    if (!Session::csrfValid(Input::post("Csrf"))) {
        $errors["Form"] = "Your session expired. Please try again.";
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

    if (!in_array($division, $divisions, true)) {
        $errors["Division"] = "Please select your division.";
    } elseif (!in_array($district, $districts[$division], true)) {
        $errors["District"] = "Please select your district.";
    } elseif (!isset($upazilas[$district])
              || !in_array($upazila, $upazilas[$district], true)) {
        $errors["Upazila"] = "Please select your upazila/thana.";
    }

    if (!in_array($userType, ["Citizen", "Officer", "Field Worker", "Administrator"], true)) {
        $errors["UserType"] = "Please select your user type.";
    }

    if (!Setting::isOn("allow_registration", "yes")) {
        $errors["Form"] = "Registration is closed at the moment.";
    } elseif (!isset($errors["Nid"]) && Citizen::nidExists($nid)) {
        $errors["Nid"] = "This NID is already registered.";
    }

    if (empty($errors)) {
        $registration = new Registration($name, $division, $district, $upazila, $userType);
        if (!Citizen::register($registration, $nid)) {
            $errors["Form"] = "Could not save. Please try again.";
        }
    }

    Json::fail($errors);

    if (empty($errors)) {
        Session::setFlash("loginMessage", "Registration successful. Please log in.");
        Json::redirect("login1.php");
    }
}

$csrfToken = Session::csrfToken();

require __DIR__ . "/../View/registration1.php";
