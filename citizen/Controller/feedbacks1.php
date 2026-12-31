<?php
require_once __DIR__ . "/../Model/Session.php";
require_once __DIR__ . "/../Model/Input.php";
require_once __DIR__ . "/../Model/FeedbackFilter.php";

Session::requireLogin();
$currentUser = Session::user();

$type = Input::get("type", "All");

if ($type === "" || Input::length($type) > 50
    || !preg_match('/^[\p{L}\p{N} &\'-]+$/u', $type)) {
    $type = "All";
}

$filter = new FeedbackFilter($type);
$feedbackFilter = $filter->type;

require __DIR__ . "/../View/feedbacks1.php";
