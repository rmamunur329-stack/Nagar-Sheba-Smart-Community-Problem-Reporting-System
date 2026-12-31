<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
require_once __DIR__ . "/../Model/Report.php";

$department = $_SESSION["Department"];
$from = textInput($_GET, "from");
$to = textInput($_GET, "to");
$status = textInput($_GET, "status");
$statuses = ["pending", "info_needed", "accepted", "assigned", "in_progress",
    "awaiting_verification", "resolved", "rejected"];

function validDate($value) {
    $date = DateTime::createFromFormat("Y-m-d", $value);
    return $date && $date->format("Y-m-d") === $value;
}
$filterError = "";
if ($from !== "" && !validDate($from)) { $from = ""; $filterError = "Invalid From date."; }
if ($to !== "" && !validDate($to)) { $to = ""; $filterError = "Invalid To date."; }
if ($from !== "" && $to !== "" && $from > $to) {
    $filterError = "From date cannot be after the To date.";
    $from = "";
    $to = "";
}
if ($status !== "" && !in_array($status, $statuses, true)) { $status = ""; }

$summary = getCategorySummary($department, $from, $to, $status);
$reports = getDepartmentReports($department, $from, $to, $status);

$pageTitle = "Department Reports";
$activePage = "department";
require __DIR__ . "/header.php";
?>
    <h2>Department Reports</h2>
    <p>Summary of all reports in the <?= e(departmentName($department)) ?> Department.</p>

    <form action="department-reports.php" method="get" onsubmit="return validateFilter()" novalidate>
      <fieldset>
        <legend>Filter</legend>
        <label for="from">From:</label>
        <input type="date" id="from" name="from" value="<?= e($from) ?>">

        <label for="to">To:</label>
        <input type="date" id="to" name="to" value="<?= e($to) ?>">

        <label for="status">Status:</label>
        <select id="status" name="status">
          <option value="">All</option>
          <?php foreach ($statuses as $item) { ?>
            <option value="<?= $item ?>" <?php if ($status === $item) echo "selected"; ?>><?= e(statusLabel($item)) ?></option>
          <?php } ?>
        </select>

        <button type="submit">Show</button>
        <a href="department-reports.php">Reset</a>
      </fieldset>
    </form>

    <p id="message" class="error"><?= e($filterError) ?></p>

    <h3>Summary by Category</h3>
    <table class="data">
      <tr>
        <th>Category</th><th>Total</th><th>Pending</th><th>In Progress</th><th>Resolved</th>
      </tr>
      <?php foreach ($summary as $row) { ?>
        <tr>
          <td><?= e($row["category"]) ?></td>
          <td><?= e($row["total"]) ?></td>
          <td><?= e($row["pending"]) ?></td>
          <td><?= e($row["progress"]) ?></td>
          <td><?= e($row["resolved"]) ?></td>
        </tr>
      <?php } ?>
      <?php if (count($summary) === 0) { ?>
        <tr><td colspan="5">No reports for this filter.</td></tr>
      <?php } ?>
    </table>

    <h3>All Reports</h3>
    <table class="data">
      <tr>
        <th>ID</th><th>Title</th><th>Worker</th><th>Date</th><th>Status</th>
      </tr>
      <?php foreach ($reports as $row) { ?>
        <tr>
          <td><a href="report-details.php?id=<?= e($row["id"]) ?>">R<?= e($row["id"]) ?></a></td>
          <td><?= e($row["title"]) ?></td>
          <td><?= e($row["worker_name"] ?? "Not assigned") ?></td>
          <td><?= e($row["created_at"]) ?></td>
          <td><span class="<?= statusClass($row["status"]) ?>"><?= e(statusLabel($row["status"])) ?></span></td>
        </tr>
      <?php } ?>
      <?php if (count($reports) === 0) { ?>
        <tr><td colspan="5">No reports for this filter.</td></tr>
      <?php } ?>
    </table>
<?php require __DIR__ . "/footer.php"; ?>
