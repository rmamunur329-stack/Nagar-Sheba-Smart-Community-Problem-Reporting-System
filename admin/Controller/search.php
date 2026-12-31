<?php
require_once __DIR__ . "/../auth.php";
requireAdminJSON();
$search = textInput($_GET, "search");
$users = [];
if ($search !== "") {
    $result = getUsers($search);
    while ($row = $result->fetch_assoc()) {
        $users[] = ["id" => $row["id"], "name" => $row["name"],
            "username" => $row["username"]];
    }
}
echo json_encode($users);
