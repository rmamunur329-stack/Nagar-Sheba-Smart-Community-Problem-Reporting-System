<?php
require_once __DIR__ . "/../Model/Session.php";
require_once __DIR__ . "/../Model/Input.php";
require_once __DIR__ . "/../Model/ReportFilter.php";

Session::requireLogin();
$currentUser = Session::user();

$status = Input::get("status", "All");
$search = Input::get("search");

if (!in_array($status, ReportFilter::$statuses, true)) {
    $status = "All";
}

if (Input::length($search) > 100) {
    $search = Input::cut($search, 100);
}

$filter = new ReportFilter($status, $search);
$statusFilter = $filter->status;
$searchText = $filter->search;

require __DIR__ . "/../View/my-reports1.php";
