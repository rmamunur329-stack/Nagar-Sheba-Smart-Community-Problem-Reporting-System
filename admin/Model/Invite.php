<?php
require_once __DIR__ . "/User.php";

function getInviteHours() {
    return [1 => "1 hour", 24 => "24 hours", 168 => "7 days"];
}

function addInvite($adminId, $hours) {
    $letters = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    $code = "";
    for ($i = 0; $i < 10; $i++) {
        $code .= $letters[random_int(0, strlen($letters) - 1)];
    }
    $ok = changeRecord(
        "INSERT INTO admin_invites (code, created_by, expires_at)
         VALUES (?, ?, NOW() + INTERVAL ? HOUR)", "sii", [$code, $adminId, $hours]
    );
    return $ok ? $code : "";
}

function getInvites() {
    return selectRecords(
        "SELECT admin_invites.code, admin_invites.expires_at,
            creators.username AS creator, members.username AS member,
            CASE WHEN used_at IS NOT NULL THEN 'used'
                 WHEN expires_at <= NOW() THEN 'expired'
                 ELSE 'unused' END AS status
         FROM admin_invites
         LEFT JOIN users AS creators ON creators.id = admin_invites.created_by
         LEFT JOIN users AS members ON members.id = admin_invites.used_by
         ORDER BY admin_invites.id DESC LIMIT 50"
    );
}

function getInvite($code) {
    $result = selectRecords(
        "SELECT admin_invites.id, users.username AS creator,
            used_at IS NOT NULL AS used, expires_at <= NOW() AS expired
         FROM admin_invites JOIN users ON users.id = admin_invites.created_by
         WHERE admin_invites.code = ? AND users.role = 'admin'
            AND users.status = 'active'
         FOR UPDATE", "s", [$code]
    );
    return $result->fetch_assoc();
}

function inviteError($code) {
    $invite = getInvite($code);
    if (!$invite) { return "Invalid referral code."; }
    if ($invite["used"]) { return "Code already used."; }
    if ($invite["expired"]) { return "Code expired."; }
    return "";
}

function addInvitedAdmin($code, $name, $username, $email, $phone, $hash, $photo) {
    global $conn;
    $conn->begin_transaction();
    $ok = inviteError($code) === "" &&
        addUser($name, $username, $email, $phone, $hash, "admin", null,
            "active", $photo) &&
        changeRecord(
            "UPDATE admin_invites SET used_at = NOW(),
                used_by = (SELECT id FROM users WHERE username = ?)
             WHERE code = ?", "ss", [$username, $code]
        );
    if ($ok) { return $conn->commit(); }
    $conn->rollback();
    return false;
}
