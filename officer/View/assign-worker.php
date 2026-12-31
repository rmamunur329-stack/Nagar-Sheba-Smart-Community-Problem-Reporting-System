<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
require_once __DIR__ . "/../Model/Report.php";

$department = $_SESSION["Department"];
$workers = getWorkers($department);
$assignable = getAssignableReports($department);

$id = $id ?? filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
$report = null;
if ($id && $id > 0) {
    $report = getReport($id, $department);
    if ($report && !in_array($report["status"], ["pending", "accepted"], true)) {
        $report = null;
        $notAssignable = true;
    }
}

$errors = $errors ?? [];
$workerId = $workerId ?? 0;
$priority = $priority ?? ($report["priority"] ?? "high");
$dueDate = $dueDate ?? "";
$instructions = $instructions ?? "";
$message = $_SESSION["AssignMessage"] ?? "";
unset($_SESSION["AssignMessage"]);

$pageTitle = "Assign Worker";
$activePage = "assign";
require __DIR__ . "/header.php";
?>
    <h2>Assign Worker</h2>
    <p>Choose a field worker to fix an accepted report.</p>
    <p class="success"><?= e($message) ?></p>

    <?php if (!empty($notAssignable)) { ?>
      <p class="error">That report cannot get a worker now (it is not pending or accepted).</p>
    <?php } ?>

    <?php if ($report) { ?>
    <form action="../Controller/assign.php" method="post" onsubmit="return validateAssign()" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="id" value="<?= e($report["id"]) ?>">
      <fieldset>
        <legend>Assignment Form</legend>
        <table class="form-table">
          <tr>
            <td><label for="reportid">Report ID:</label></td>
            <td><input type="text" id="reportid" value="R<?= e($report["id"]) ?>" readonly></td>
          </tr>
          <tr>
            <td><label for="title">Title:</label></td>
            <td><input type="text" id="title" value="<?= e($report["title"]) ?>" size="35" readonly></td>
          </tr>
          <tr>
            <td><label for="worker">Field Worker:</label></td>
            <td>
              <select id="worker" name="worker" required>
                <option value="">Select Worker</option>
                <?php foreach ($workers as $worker) { ?>
                  <option value="<?= e($worker["id"]) ?>" <?php if ((int) $workerId === (int) $worker["id"]) echo "selected"; ?>>
                    <?= e($worker["name"]) ?>
                  </option>
                <?php } ?>
              </select>
              <span class="error"><?= e($errors["worker"] ?? "") ?></span>
            </td>
          </tr>
          <tr>
            <td>Priority:</td>
            <td>
              <?php foreach (["high", "medium", "low"] as $item) { ?>
                <input type="radio" id="<?= $item ?>" name="priority" value="<?= $item ?>"
                       <?php if ($priority === $item) echo "checked"; ?>>
                <label for="<?= $item ?>"><?= ucfirst($item) ?></label>
              <?php } ?>
              <span class="error"><?= e($errors["priority"] ?? "") ?></span>
            </td>
          </tr>
          <tr>
            <td><label for="duedate">Due Date:</label></td>
            <td><input type="date" id="duedate" name="duedate" min="<?= date("Y-m-d") ?>"
                       value="<?= e($dueDate) ?>" required>
                <span class="error"><?= e($errors["duedate"] ?? "") ?></span></td>
          </tr>
          <tr>
            <td><label for="instructions">Instructions:</label></td>
            <td><textarea id="instructions" name="instructions" rows="4" cols="40" maxlength="500"><?= e($instructions) ?></textarea>
                <span class="error"><?= e($errors["instructions"] ?? "") ?></span></td>
          </tr>
          <tr>
            <td></td>
            <td>
              <button type="submit">Assign Worker</button>
              <input type="reset" value="Clear">
            </td>
          </tr>
        </table>
      </fieldset>
    </form>
    <p id="message" class="error"><?= e($errors["Form"] ?? "") ?></p>
    <?php } ?>

    <h3>Reports Waiting for a Worker</h3>
    <table class="data">
      <tr><th>ID</th><th>Title</th><th>Action</th></tr>
      <?php foreach ($assignable as $row) { ?>
        <tr>
          <td>R<?= e($row["id"]) ?></td>
          <td><?= e($row["title"]) ?></td>
          <td><a href="assign-worker.php?id=<?= e($row["id"]) ?>">Assign</a></td>
        </tr>
      <?php } ?>
      <?php if (count($assignable) === 0) { ?>
        <tr><td colspan="3">No reports are waiting for a worker.</td></tr>
      <?php } ?>
    </table>

    <h3>Available Workers</h3>
    <table class="data">
      <tr><th>Name</th><th>Department</th><th>Active Tasks</th></tr>
      <?php foreach ($workers as $worker) { ?>
        <tr>
          <td><?= e($worker["name"]) ?></td>
          <td><?= e(departmentName($department)) ?></td>
          <td><?= e($worker["active_tasks"]) ?></td>
        </tr>
      <?php } ?>
      <?php if (count($workers) === 0) { ?>
        <tr><td colspan="3">No field workers in this department yet.</td></tr>
      <?php } ?>
    </table>
<?php require __DIR__ . "/footer.php"; ?>
