<?php
require_once __DIR__ . "/../../auth.php";
requireWorker();
require_once __DIR__ . "/../../Model/Task.php";

$errors = $errors ?? [];
$taskId = $taskId ?? (int) textInput($_GET, "id");
$newStatus = $newStatus ?? "";
$workDate = $workDate ?? date("Y-m-d");
$note = $note ?? "";

$openTasks = getOpenTasks($_SESSION["LoggedInId"]);
$currentStatus = "";

$pageTitle = "Update Task";
$activePage = "update";
require __DIR__ . "/header.php";
?>
    <h2>Update Task</h2>
    <p>Fill in this form after you visit the place or finish the work.</p>
    <span class="error"><?= e($errors["form"] ?? "") ?></span>

    <form id="updateForm" action="../../Controller/field_worker/updateTask.php" method="post"
      enctype="multipart/form-data" onsubmit="return validateUpdate()" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <fieldset>
        <legend>Work Information</legend>
        <table class="form-table">
          <tr>
            <td><label for="task">Task:</label></td>
            <td>
              <select id="task" name="task" onchange="loadCurrentStatus()">
                <option value="">-- Select Task --</option>
                <?php foreach ($openTasks as $task) { ?>
                  <option value="<?= e($task["id"]) ?>"
                    <?php if ($task["id"] == $taskId) { echo "selected"; $currentStatus = $task["status"]; } ?>>
                    T<?= e($task["id"]) ?> - <?= e($task["title"]) ?></option>
                <?php } ?>
              </select>
              <span class="error" id="taskError"><?= e($errors["task"] ?? "") ?></span>
            </td>
          </tr>
          <tr>
            <td>Current Status:</td>
            <td id="currentStatus"><?= $currentStatus === "" ? "-" : showStatus($currentStatus) ?></td>
          </tr>
          <tr>
            <td><label for="newStatus">New Status:</label></td>
            <td>
              <select id="newStatus" name="newStatus" onchange="showResolvedFields()">
                <option value="">-- Select Status --</option>
                <option value="In Progress" <?php if ($newStatus === "In Progress") echo "selected"; ?>>In Progress</option>
                <option value="Resolved" <?php if ($newStatus === "Resolved") echo "selected"; ?>>Resolved</option>
              </select>
              <span class="error" id="statusError"><?= e($errors["newStatus"] ?? "") ?></span>
            </td>
          </tr>
          <tr>
            <td><label for="workDate">Work Date:</label></td>
            <td>
              <input type="date" id="workDate" name="workDate" value="<?= e($workDate) ?>">
              <span class="error" id="dateError"><?= e($errors["workDate"] ?? "") ?></span>
            </td>
          </tr>
          <tr>
            <td><label for="note">Work Note:</label></td>
            <td>
              <textarea id="note" name="note" rows="5" maxlength="500" placeholder="What work did you do?"><?= e($note) ?></textarea>
              <span class="error" id="noteError"><?= e($errors["note"] ?? "") ?></span>
            </td>
          </tr>
          <tr id="photoRow">
            <td><label for="photo">Photo:</label></td>
            <td>
              <input type="file" id="photo" name="photo" accept="image/jpeg,image/png">
              <span class="error" id="photoError"><?= e($errors["photo"] ?? "") ?></span>
            </td>
          </tr>
          <tr id="confirmRow">
            <td></td>
            <td>
              <input type="checkbox" id="confirmWork" name="confirmWork" value="yes"
                <?php if (isset($_POST["confirmWork"])) echo "checked"; ?>>
              <label for="confirmWork">The work is finished and the area is clean</label>
              <span class="error" id="confirmError"><?= e($errors["confirmWork"] ?? "") ?></span>
            </td>
          </tr>
          <tr>
            <td></td>
            <td>
              <input type="submit" class="btn" value="Save Update">
              <a href="../../View/field_worker/update-task.php" class="btn btn-grey">Clear</a>
            </td>
          </tr>
        </table>
      </fieldset>
    </form>
<?php require __DIR__ . "/footer.php"; ?>
