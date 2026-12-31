<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
require_once __DIR__ . "/../Model/Report.php";

$department = $_SESSION["Department"];
$counts = getReportCounts($department);
$recent = getRecentReports($department);
$message = $_SESSION["DashboardMessage"] ?? "";
unset($_SESSION["DashboardMessage"]);

$pageTitle = "Officer Dashboard";
$activePage = "dashboard";
require __DIR__ . "/header.php";
?>
    <h2>Officer Dashboard</h2>
    <p>Welcome, <?= e($_SESSION["LoggedInName"]) ?>. Here is a summary of your department's reports.</p>
    <p class="success"><?= e($message) ?></p>

    <div class="cards" id="statCards">
      <div class="card"><h3>Total</h3><p id="countTotal"><?= $counts["total"] ?></p></div>
      <div class="card"><h3>Pending</h3><p id="countPending"><?= $counts["pending"] ?></p></div>
      <div class="card"><h3>In Progress</h3><p id="countProgress"><?= $counts["progress"] ?></p></div>
      <div class="card"><h3>To Verify</h3><p id="countVerify"><?= $counts["verify"] ?></p></div>
      <div class="card"><h3>Resolved</h3><p id="countResolved"><?= $counts["resolved"] ?></p></div>
    </div>

    <h2>Quick Links</h2>
    <a class="btn" href="review-reports.php">Review Reports</a>
    <a class="btn" href="assign-worker.php">Assign Worker</a>
    <a class="btn" href="verify-resolution.php">Verify Resolution</a>
    <a class="btn" href="department-reports.php">Department Reports</a>

    <h2>Recent Reports</h2>
    <table class="data">
      <tr>
        <th>ID</th><th>Title</th><th>Location</th><th>Status</th><th>Action</th>
      </tr>
      <?php foreach ($recent as $row) { ?>
        <tr>
          <td>R<?= e($row["id"]) ?></td>
          <td><?= e($row["title"]) ?></td>
          <td><?= e($row["location"]) ?></td>
          <td><span class="<?= statusClass($row["status"]) ?>"><?= e(statusLabel($row["status"])) ?></span></td>
          <td>
            <?php if ($row["status"] === "awaiting_verification") { ?>
              <a href="verify-resolution.php?id=<?= e($row["id"]) ?>">Verify</a>
            <?php } else { ?>
              <a href="report-details.php?id=<?= e($row["id"]) ?>">View</a>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
      <?php if (count($recent) === 0) { ?>
        <tr><td colspan="5">No reports yet.</td></tr>
      <?php } ?>
    </table>
<?php require __DIR__ . "/footer.php"; ?>
