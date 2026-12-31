<?php
require_once __DIR__ . "/../Model/Json.php";
require_once __DIR__ . "/../Model/Input.php";
require_once __DIR__ . "/../Model/Location.php";

$division = Input::get("division");
$district = Input::get("district");

if ($division !== "") {
    if (!isset(Location::$districts[$division])) {
        Json::send(["error" => "Unknown division."], 404);
    }
    Json::send(["districts" => Location::$districts[$division]]);
}

if ($district !== "") {
    if (!isset(Location::$upazilas[$district])) {
        Json::send(["error" => "Unknown district."], 404);
    }
    Json::send(["upazilas" => Location::$upazilas[$district]]);
}

Json::send(["error" => "Send ?division=... or ?district=..."], 400);
