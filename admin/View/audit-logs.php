<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/AuditLog.php";
$perPage = 20;
$search = textInput($_GET, "search");
$action = textInput($_GET, "action");
$date = textInput($_GET, "date");
if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)) { $date = ""; }
$page = min(idInput($_GET, "page") ?: 1, 100000);
$logs = getAuditLogs($search, $action, $date, $page, $perPage)->fetch_all(MYSQLI_ASSOC);
$hasNext = count($logs) > $perPage;
$logs = array_slice($logs, 0, $perPage);
$filters = ["search" => $search, "action" => $action, "date" => $date];
$currentPage = "audit-logs.php";
require __DIR__ . "/header.php";
?>
<h2>Audit Logs</h2>
<form class="filter" action="../View/audit-logs.php" method="get">
    <label class="inline">Search
        <input type="text" name="search" maxlength="100"
            placeholder="Username or details" value="<?= e($search) ?>">
    </label>
    <label class="inline">Action
        <select name="action">
            <option value="">All</option>
            <?php foreach (["login", "login failed", "logout", "create",
                "update", "delete"] as $option) { ?>
                <option value="<?= $option ?>"
                    <?php if ($action === $option) echo "selected"; ?>><?= ucfirst($option) ?></option>
            <?php } ?>
        </select>
    </label>
    <label class="inline">Date
        <input type="date" name="date" value="<?= e($date) ?>">
    </label>
    <div>
        <button type="submit">Filter</button>
        <a href="../View/audit-logs.php">Show all</a>
    </div>
</form>
<div><?php if (empty($logs)) echo "No matches."; ?></div>
<div class="scroll"><table>
    <tr><th>ID</th><th>Date</th><th>Username</th><th>Action</th>
        <th>Details</th><th>IP address</th></tr>
    <?php foreach ($logs as $row) { ?>
        <tr>
            <td><?= e($row["id"]) ?></td>
            <td><?= e($row["created_at"]) ?></td>
            <td><?= e($row["username"]) ?></td>
            <td><?= e(ucfirst($row["action"])) ?></td>
            <td><?= e($row["details"]) ?></td>
            <td><?= e($row["ip_address"]) ?></td>
        </tr>
    <?php } ?>
</table></div>
<p>
    <?php if ($page > 1) { ?>
        <a href="../View/audit-logs.php?<?= e(http_build_query($filters + ["page" => $page - 1])) ?>">Previous</a>
    <?php } ?>
    Page <?= e($page) ?>
    <?php if ($hasNext) { ?>
        <a href="../View/audit-logs.php?<?= e(http_build_query($filters + ["page" => $page + 1])) ?>">Next</a>
    <?php } ?>
</p>
<?php require __DIR__ . "/footer.php"; ?>
