<?php
require_once __DIR__ . "/../../auth.php";
requireWorker();
require_once __DIR__ . "/../../Model/Task.php";

$status = textInput($_GET, "status");
if (!in_array($status, ["", "Resolved", "Verified"], true)) {
    $status = "";
}
$tasks = getFinishedTasks($_SESSION["LoggedInId"], $status);

$pageTitle = "Task History";
$activePage = "history";
require __DIR__ . "/header.php";
?>
    <h2>Task History</h2>
    <p>Finished tasks are listed here. An officer checks every resolved task before it is verified.</p>

    <form class="filter" action="task-history.php" method="get">
      <label for="status">Status:</label>
      <select id="status" name="status" onchange="this.form.submit()">
        <option value="">All</option>
        <option value="Resolved" <?php if ($status === "Resolved") echo "selected"; ?>>Resolved</option>
        <option value="Verified" <?php if ($status === "Verified") echo "selected"; ?>>Verified</option>
      </select>
    </form>

    <div class="table-area">
      <table>
        <tr>
          <th>Task ID</th>
          <th>Problem</th>
          <th>Location</th>
          <th>Finished On</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
        <?php foreach ($tasks as $task) { ?>
          <tr>
            <td>T<?= e($task["id"]) ?></td>
            <td><?= e($task["title"]) ?></td>
            <td><?= e($task["location"]) ?></td>
            <td><?= showDate($task["finished_date"]) ?></td>
            <td><?= showStatus($task["status"]) ?></td>
            <td><a href="task-details.php?id=<?= e($task["id"]) ?>">View</a></td>
          </tr>
        <?php } ?>
        <?php if (empty($tasks)) { ?>
          <tr><td colspan="6">No task found.</td></tr>
        <?php } ?>
      </table>
    </div>
    <p>Total tasks: <b><?= count($tasks) ?></b></p>
<?php require __DIR__ . "/footer.php"; ?>
