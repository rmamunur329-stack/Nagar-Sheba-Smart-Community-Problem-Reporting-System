<?php
require_once __DIR__ . "/../Model/Session.php";
require_once __DIR__ . "/../Model/Report.php";

Session::requireLogin();
$currentUser = Session::user();

$newReportType = "";
$reportCount = Report::countOf($currentUser["id"]);

$flash = Session::pullFlash("newReport");
if (is_string($flash)) {
    $newReportType = $flash;
}

require __DIR__ . "/../View/dashboard1.php";
