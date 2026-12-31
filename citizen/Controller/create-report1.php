<?php
require_once __DIR__ . "/../Model/Json.php";
require_once __DIR__ . "/../Model/Session.php";
require_once __DIR__ . "/../Model/Input.php";
require_once __DIR__ . "/../Model/Report.php";

Session::requireLogin();
$currentUser = Session::user();

$reportTypes = Report::types();

$reportType = "";
$location = Citizen::area($currentUser);
$details = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $reportType = Input::post("ReportType");
    $location = Input::post("Location");
    $details = str_replace("\r\n", "\n", Input::post("Details"));

    if (!Session::csrfValid(Input::post("Csrf"))) {
        $errors["Form"] = "Your session expired. Please try again.";
    }

    if (!in_array($reportType, $reportTypes, true)) {
        $errors["ReportType"] = "Please choose a type of report.";
    }

    if (Input::length($location) < 3 || Input::length($location) > 150) {
        $errors["Location"] = "Please enter the location (3 to 150 characters).";
    }

    if (Input::length($details) < 10) {
        $errors["Details"] = "Please describe the problem in at least 10 characters.";
    } elseif (Input::length($details) > 500) {
        $errors["Details"] = "The description must be 500 characters or less.";
    }

    if (empty($errors)) {
        $report = new Report($reportType, $location, $details);
        if (!$report->save($currentUser["id"])) {
            $errors["Form"] = "Could not save the report. Please try again.";
        }
    }

    Json::fail($errors);

    if (empty($errors)) {
        Session::setFlash("newReport", $report->reportType);
        Json::redirect("dashboard1.php");
    }
}

$csrfToken = Session::csrfToken();

require __DIR__ . "/../View/create-report1.php";
