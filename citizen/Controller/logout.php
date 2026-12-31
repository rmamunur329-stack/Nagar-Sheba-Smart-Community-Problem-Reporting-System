<?php
require_once __DIR__ . "/../Model/Session.php";

Session::logout();
header("Location: login1.php");
exit;
