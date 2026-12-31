<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
require_once __DIR__ . "/../Model/Report.php";

$department = $_SESSION["Department"];
$id = $id ?? filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid report ID."); }
$report = getReport($id, $department);
if (!$report) { die("Report not found in your department."); }
$history = getReportHistory($id);

$errors = $errors ?? [];
$decision = $decision ?? "accept";
$priority = $priority ?? $report["priority"];
$remarks = $remarks ?? "";
$message = $_SESSION["DetailsMessage"] ?? "";
unset($_SESSION["DetailsMessage"]);
$canDecide = in_array($report["status"], ["pending", "info_needed"], true);

$pageTitle = "Report Details";
$activePage = "review";
require __DIR__ . "/header.php";
?>
    <h2>Report Details</h2>
    <p class="success"><?= e($message) ?></p>

    <div class="row">
      <div class="left">
        <table class="data">
          <tr><th>Report ID</th><td>R<?= e($report["id"]) ?></td></tr>
          <tr><th>Title</th><td><?= e($report["title"]) ?></td></tr>
          <tr><th>Category</th><td><?= e($report["category"]) ?></td></tr>
          <tr><th>Location</th><td><?= e($report["location"]) ?></td></tr>
          <tr><th>Submitted By</th><td>Citizen: <?= e($report["citizen_name"]) ?></td></tr>
          <tr><th>Date</th><td><?= e($report["created_at"]) ?></td></tr>
          <tr><th>Priority</th><td><?= e(ucfirst($report["priority"])) ?></td></tr>
          <tr><th>Status</th><td><span class="<?= statusClass($report["status"]) ?>"><?= e(statusLabel($report["status"])) ?></span></td></tr>
          <tr><th>Assigned Worker</th><td><?= e($report["worker_name"] ?? "Not assigned") ?></td></tr>
          <tr><th>Description</th><td><?= e($report["description"]) ?></td></tr>
          <?php if ($report["officer_remarks"] !== "") { ?>
            <tr><th>Officer Remarks</th><td><?= e($report["officer_remarks"]) ?></td></tr>
          <?php } ?>
        </table>
      </div>

      <div class="right">
        <p><b>Photo Evidence</b></p>
        <?php if ($report["photo"] !== "") { ?>
          <img src="../Controller/photo.php?id=<?= e($report["id"]) ?>&amp;type=before"
               width="250" height="160" alt="Report Photo">
        <?php } else { ?>
          <p>No photo uploaded.</p>
        <?php } ?>
      </div>
    </div>

    <?php if ($canDecide) { ?>
    <form action="../Controller/decision.php" method="post" onsubmit="return validateDecision()" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="id" value="<?= e($report["id"]) ?>">
      <fieldset>
        <legend>Officer Decision</legend>
        <table class="form-table">
          <tr>
            <td><label for="decision">Decision:</label></td>
            <td>
              <select id="decision" name="decision">
                <option value="accept" <?php if ($decision === "accept") echo "selected"; ?>>Accept Report</option>
                <option value="reject" <?php if ($decision === "reject") echo "selected"; ?>>Reject Report</option>
                <option value="info" <?php if ($decision === "info") echo "selected"; ?>>Need More Information</option>
              </select>
              <span class="error"><?= e($errors["decision"] ?? "") ?></span>
            </td>
          </tr>
          <tr>
            <td><label for="priority">Priority:</label></td>
            <td>
              <select id="priority" name="priority">
                <?php foreach (["high", "medium", "low"] as $item) { ?>
                  <option value="<?= $item ?>" <?php if ($priority === $item) echo "selected"; ?>><?= ucfirst($item) ?></option>
                <?php } ?>
              </select>
              <span class="error"><?= e($errors["priority"] ?? "") ?></span>
            </td>
          </tr>
          <tr>
            <td><label for="remarks">Remarks:</label></td>
            <td><textarea id="remarks" name="remarks" rows="4" cols="40" maxlength="500"><?= e($remarks) ?></textarea>
                <span class="error"><?= e($errors["remarks"] ?? "") ?></span></td>
          </tr>
          <tr>
            <td></td>
            <td>
              <button type="submit">Submit Decision</button>
              <a class="btn" href="assign-worker.php?id=<?= e($report["id"]) ?>">Assign Worker</a>
              <a class="btn btn-red" href="review-reports.php">Back</a>
            </td>
          </tr>
        </table>
      </fieldset>
    </form>
    <p id="message" class="error"><?= e($errors["Form"] ?? "") ?></p>
    <?php } else { ?>
      <p>A decision has already been made on this report.</p>
      <?php if ($report["status"] === "accepted") { ?>
        <a class="btn" href="assign-worker.php?id=<?= e($report["id"]) ?>">Assign Worker</a>
      <?php } ?>
      <a class="btn btn-red" href="review-reports.php">Back</a>
    <?php } ?>

    <h3>Report History</h3>
    <table class="data">
      <tr><th>Date</th><th>By</th><th>Status</th><th>Note</th></tr>
      <?php foreach ($history as $item) { ?>
        <tr>
          <td><?= e($item["created_at"]) ?></td>
          <td><?= e($item["name"]) ?></td>
          <td><?= e(statusLabel($item["status"])) ?></td>
          <td><?= e($item["note"]) ?></td>
        </tr>
      <?php } ?>
      <?php if (count($history) === 0) { ?>
        <tr><td colspan="4">No updates yet.</td></tr>
      <?php } ?>
    </table>
<?php require __DIR__ . "/footer.php"; ?>
