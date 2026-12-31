<?php
require_once __DIR__ . "/../../auth.php";
requireWorker();
require_once __DIR__ . "/../../Model/Task.php";

$task = getTask((int) textInput($_GET, "id"), $_SESSION["LoggedInId"]);
$message = $_SESSION["TaskMessage"] ?? "";
unset($_SESSION["TaskMessage"]);

$pageTitle = "Task Details";
$activePage = "tasks";
require __DIR__ . "/header.php";
?>
    <h2>Task Details</h2>

<?php if (!$task) { ?>
    <p>
      No task selected. Please choose one from <a href="assigned-tasks.php">Assigned Tasks</a>.
    </p>
<?php } else {
    $updates = getTaskUpdates($task["id"]);
?>
    <?php if ($message !== "") { ?>
      <p class="success"><?= e($message) ?></p>
    <?php } ?>

    <table class="info">
      <tr>
        <th>Task ID</th>
        <td>T<?= e($task["id"]) ?></td>
      </tr>
      <tr>
        <th>Problem</th>
        <td><?= e($task["title"]) ?></td>
      </tr>
      <tr>
        <th>Location</th>
        <td><?= e($task["location"]) ?></td>
      </tr>
      <tr>
        <th>Description</th>
        <td><?= e($task["description"]) ?></td>
      </tr>
      <tr>
        <th>Reported By</th>
        <td><?= e($task["citizen_name"]) ?></td>
      </tr>
      <tr>
        <th>Priority</th>
        <td><?= showPriority($task["priority"]) ?></td>
      </tr>
      <tr>
        <th>Assigned Date</th>
        <td><?= empty($updates) ? "-" : showDate($updates[0]["work_date"]) ?></td>
      </tr>
      <tr>
        <th>Deadline</th>
        <td><?= showDate($task["deadline"]) ?></td>
      </tr>
      <tr>
        <th>Status</th>
        <td><?= showStatus($task["status"]) ?></td>
      </tr>
    </table>

    <h3>Work Updates</h3>
    <div class="table-area">
      <table>
        <tr>
          <th>Date</th>
          <th>Status</th>
          <th>Note</th>
          <th>Photo</th>
        </tr>
        <?php foreach ($updates as $update) { ?>
          <tr>
            <td><?= showDate($update["work_date"]) ?></td>
            <td><?= showStatus($update["status"]) ?></td>
            <td><?= e($update["note"]) ?></td>
            <td>
              <?php if ($update["photo"] !== "") { ?>
                <a href="../../Controller/field_worker/photo.php?id=<?= e($update["id"]) ?>" target="_blank">View</a>
              <?php } else { ?>
                -
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
      </table>
    </div>

    <br>
    <?php if (isOpenTask($task)) { ?>
      <a href="update-task.php?id=<?= e($task["id"]) ?>" class="btn">Update Task</a>
    <?php } ?>
    <a href="assigned-tasks.php" class="btn btn-grey">Back to Tasks</a>
<?php } ?>
<?php require __DIR__ . "/footer.php"; ?>
