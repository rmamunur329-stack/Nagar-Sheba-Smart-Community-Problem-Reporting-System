<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/Report.php";
require_once __DIR__ . "/../Model/AuditLog.php";
$isAdmin = isAdmin();
if ($isAdmin) {
    $counts = getDashboardCounts();
    $reports = getLatestReports();
    $logs = getAuditLogs("", "", "", 1, 5);
} else {
    $user = currentAccount();
}
$currentPage = "dashboard.php";
require __DIR__ . "/header.php";
?>
<h2>Welcome, <?= e($_SESSION["LoggedInUsername"]) ?></h2>
<?php if ($isAdmin) { ?>
<div class="cards">
    <a href="../View/manage-users.php"><b><?= e($counts["users"]) ?></b> Users</a>
    <a href="../View/manage-departments.php"><b><?= e($counts["departments"]) ?></b> Departments</a>
    <a href="../View/manage-categories.php"><b><?= e($counts["categories"]) ?></b> Categories</a>
    <div><b><?= e($counts["reports"]) ?></b> Reports</div>
    <div><b><?= e($counts["pending"]) ?></b> Pending</div>
    <div><b><?= e($counts["in_progress"]) ?></b> In progress</div>
    <div><b><?= e($counts["resolved"]) ?></b> Resolved</div>
</div>
<p><a class="button" href="../View/invite-admin.php">Invite Admin</a></p>

<h3>Latest Reports</h3>
<div class="scroll"><table>
    <tr><th>ID</th><th>Title</th><th>Category</th><th>Location</th>
        <th>Citizen</th><th>Status</th><th>Date</th></tr>
    <?php while ($row = $reports->fetch_assoc()) { ?>
        <tr>
            <td><?= e($row["id"]) ?></td>
            <td><?= e($row["title"]) ?></td>
            <td><?= e($row["category"]) ?></td>
            <td><?= e($row["location"]) ?></td>
            <td><?= e($row["citizen"]) ?></td>
            <td><span class="badge <?= e(str_replace(" ", "-", $row["status"])) ?>"><?= e(ucfirst($row["status"])) ?></span></td>
            <td><?= e($row["created_at"]) ?></td>
        </tr>
    <?php } ?>
</table></div>

<h3>Recent Activity</h3>
<div class="scroll"><table>
    <tr><th>Date</th><th>Username</th><th>Action</th><th>Details</th></tr>
    <?php foreach (array_slice($logs->fetch_all(MYSQLI_ASSOC), 0, 5) as $row) { ?>
        <tr>
            <td><?= e($row["created_at"]) ?></td>
            <td><?= e($row["username"]) ?></td>
            <td><?= e(ucfirst($row["action"])) ?></td>
            <td><?= e($row["details"]) ?></td>
        </tr>
    <?php } ?>
</table></div>
<p><a href="../View/audit-logs.php">See all audit logs</a></p>
<?php } else { ?>
    <h3>My Profile</h3>
    <div class="card">
    <?php if (hasUpload($user["photo"])) { ?>
        <img class="photo" alt="My photo"
            src="../Controller/photo.php?file=<?= e($user["photo"]) ?>">
    <?php } ?>
    <p>Name: <?= e($user["name"]) ?></p>
    <p>Username: <?= e($user["username"]) ?></p>
    <p>Email: <?= e($user["email"]) ?></p>
    <p>Phone: <?= e($user["phone"]) ?></p>
    <p>Role: <?= e(roleName($user["role"])) ?></p>
    </div>
<?php } ?>
<?php require __DIR__ . "/footer.php"; ?>
