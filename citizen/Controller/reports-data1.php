<?php
require_once __DIR__ . "/../Model/Json.php";
require_once __DIR__ . "/../Model/Session.php";
require_once __DIR__ . "/../Model/Report.php";

Session::requireLogin();
$currentUser = Session::user();

Json::send(["reports" => Report::allOf($currentUser["id"])]);
