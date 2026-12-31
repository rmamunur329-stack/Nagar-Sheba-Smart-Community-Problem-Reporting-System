<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
require_once __DIR__ . "/../Model/Report.php";

$department = $_SESSION["Department"];
$waiting = getReportsToVerify($department);

$id = $id ?? filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if ((!$id || $id <= 0) && count($waiting) > 0) {
    $id = (int) $waiting[0]["id"];
}
$report = null;
if ($id && $id > 0) {
    $report = getReport($id, $department);
    if ($report && $report["status"] !== "awaiting_verification") {
        $report = null;
    }
}

$errors = $errors ?? [];
$verifyDecision = $verifyDecision ?? "approve";
$remarks = $remarks ?? "";
$message = $_SESSION["VerifyMessage"] ?? "";
unset($_SESSION["VerifyMessage"]);

$pageTitle = "Verify Resolution";
$activePage = "verify";
require __DIR__ . "/header.php";
?>
    <h2>Verify Resolution</h2>
    <p>Check the work done by the field worker before closing the report.</p>
    <p class="success"><?= e($message) ?></p>

    <?php if ($report) { ?>
    <table class="data">
      <tr><th>Report ID</th><td>R<?= e($report["id"]) ?></td></tr>
      <tr><th>Title</th><td><?= e($report["title"]) ?></td></tr>
      <tr><th>Location</th><td><?= e($report["location"]) ?></td></tr>
      <tr><th>Assigned Worker</th><td><?= e($report["worker_name"] ?? "Not assigned") ?></td></tr>
      <tr><th>Worker's Note</th><td><?= e($report["worker_note"]) ?></td></tr>
      <tr><th>Status</th><td><span class="verify"><?= e(statusLabel($report["status"])) ?></span></td></tr>
    </table>

    <div class="row">
      <div class="right">
        <p><b>Before</b></p>
        <?php if ($report["photo"] !== "") { ?>
          <img src="../Controller/photo.php?id=<?= e($report["id"]) ?>&amp;type=before"
               width="250" height="160" alt="Before Photo">
        <?php } else { ?><p>No photo.</p><?php } ?>
      </div>
      <div class="right">
        <p><b>After</b></p>
        <?php if ($report["after_photo"] !== "") { ?>
          <img src="../Controller/photo.php?id=<?= e($report["id"]) ?>&amp;type=after"
               width="250" height="160" alt="After Photo">
        <?php } else { ?><p>No photo.</p><?php } ?>
      </div>
    </div>

    <br>
    <form action="../Controller/verify.php" method="post" onsubmit="return validateVerify()" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="id" value="<?= e($report["id"]) ?>">
      <fieldset>
        <legend>Verification</legend>
        <table class="form-table">
          <tr>
            <td>Decision:</td>
            <td>
              <input type="radio" id="approve" name="decision" value="approve"
                     <?php if ($verifyDecision === "approve") echo "checked"; ?>>
              <label for="approve">Approve (mark as Resolved)</label>
              <input type="radio" id="reject" name="decision" value="reject"
                     <?php if ($verifyDecision === "reject") echo "checked"; ?>>
              <label for="reject">Reject (send back to worker)</label>
              <span class="error"><?= e($errors["decision"] ?? "") ?></span>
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
              <input type="checkbox" id="checked" name="checked" value="yes" required>
              <label for="checked">I have checked the photos and the work</label>
              <span class="error"><?= e($errors["checked"] ?? "") ?></span>
            </td>
          </tr>
          <tr>
            <td></td>
            <td><button type="submit">Submit</button></td>
          </tr>
        </table>
      </fieldset>
    </form>
    <p id="message" class="error"><?= e($errors["Form"] ?? "") ?></p>
    <?php } else { ?>
      <p>No report is waiting for verification.</p>
    <?php } ?>

    <h3>All Reports Awaiting Verification</h3>
    <table class="data">
      <tr><th>ID</th><th>Title</th><th>Location</th><th>Worker</th><th>Action</th></tr>
      <?php foreach ($waiting as $row) { ?>
        <tr>
          <td>R<?= e($row["id"]) ?></td>
          <td><?= e($row["title"]) ?></td>
          <td><?= e($row["location"]) ?></td>
          <td><?= e($row["worker_name"] ?? "") ?></td>
          <td><a href="verify-resolution.php?id=<?= e($row["id"]) ?>">Verify</a></td>
        </tr>
      <?php } ?>
      <?php if (count($waiting) === 0) { ?>
        <tr><td colspan="5">Nothing to verify.</td></tr>
      <?php } ?>
    </table>
<?php require __DIR__ . "/footer.php"; ?>
