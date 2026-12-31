<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Invite.php";
require_once __DIR__ . "/../Model/AuditLog.php";
$hours = idInput($_POST, "InviteHours");
if (!isset(getInviteHours()[$hours])) {
    redirectWithMessage("invite-admin.php", "Select how long the code can be used.");
}
$code = addInvite($_SESSION["LoggedInId"], $hours);
if ($code === "") {
    redirectWithMessage("invite-admin.php", "Could not create the code. Try again.");
}
addAuditLog($_SESSION["LoggedInUsername"], "create",
    "Admin referral code for " . getInviteHours()[$hours]);
redirectWithMessage("invite-admin.php", "New referral code: " . $code);
