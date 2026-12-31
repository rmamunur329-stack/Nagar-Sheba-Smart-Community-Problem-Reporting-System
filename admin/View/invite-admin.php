<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Invite.php";
$invites = getInvites();
$currentPage = "manage-users.php";
require __DIR__ . "/header.php";
?>
<h2>Invite Admin</h2>
<form class="card" action="../Controller/inviteAdmin.php" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <p>Create a code and give it to the new admin. They enter it as the
        Referral Code on the Registration page. Each code works once.</p>
    <label>Code can be used for
        <select name="InviteHours">
            <?php foreach (getInviteHours() as $hours => $hoursText) { ?>
                <option value="<?= $hours ?>"
                    <?php if ($hours === 24) echo "selected"; ?>><?= $hoursText ?></option>
            <?php } ?>
        </select>
    </label>
    <button type="submit">Create Code</button>
</form>

<h3>Referral Codes</h3>
<div class="scroll"><table>
    <tr><th>Code</th><th>Created by</th><th>Expires</th><th>Status</th><th>Used by</th></tr>
    <?php while ($row = $invites->fetch_assoc()) { ?>
        <tr>
            <td><?= e($row["code"]) ?></td>
            <td><?= e($row["creator"] ?? "Deleted user") ?></td>
            <td><?= e($row["expires_at"]) ?></td>
            <td><span class="badge <?= e($row["status"]) ?>"><?= e(ucfirst($row["status"])) ?></span></td>
            <td><?= e($row["member"] ?? ($row["status"] === "used" ? "Deleted user" : "")) ?></td>
        </tr>
    <?php } ?>
</table></div>
<?php require __DIR__ . "/footer.php"; ?>
