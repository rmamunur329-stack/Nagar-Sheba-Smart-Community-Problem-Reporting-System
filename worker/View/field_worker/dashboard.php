<?php
require_once __DIR__ . "/../../auth.php";
requireWorker();
require_once __DIR__ . "/../../Model/Worker.php";
require_once __DIR__ . "/../../Model/Task.php";

$userId = $_SESSION["LoggedInId"];
$worker = getWorker($userId);
$urgentTasks = getOpenTasks($userId, "", "High");

$pageTitle = "Field Worker Dashboard";
$activePage = "dashboard";
require __DIR__ . "/header.php";
?>
    <h2>Field Worker Dashboard</h2>
    <p>Welcome, <b><?= e($worker["name"]) ?></b> (Worker ID: <?= e($worker["worker_id"]) ?>, <?= e($worker["department"]) ?>)</p>

    <div class="box">
      <h3><?= countTasks($userId, "Assigned") ?></h3>
      <p>New Tasks</p>
    </div>
    <div class="box">
      <h3><?= countTasks($userId, "In Progress") ?></h3>
      <p>In Progress</p>
    </div>
    <div class="box">
      <h3><?= countTasks($userId, "Resolved") ?></h3>
      <p>Waiting for Officer</p>
    </div>
    <div class="box">
      <h3><?= countTasks($userId, "Verified") ?></h3>
      <p>Verified</p>
    </div>

    <h3>High Priority Tasks</h3>
    <div class="table-area">
      <table>
        <tr>
          <th>Task ID</th>
          <th>Problem</th>
          <th>Deadline</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
        <?php foreach ($urgentTasks as $task) { ?>
          <tr>
            <td>T<?= e($task["id"]) ?></td>
            <td><?= e($task["title"]) ?></td>
            <td><?= showDate($task["deadline"]) ?></td>
            <td><?= showStatus($task["status"]) ?></td>
            <td><a href="task-details.php?id=<?= e($task["id"]) ?>">View</a></td>
          </tr>
        <?php } ?>
        <?php if (empty($urgentTasks)) { ?>
          <tr><td colspan="5">No urgent task right now.</td></tr>
        <?php } ?>
      </table>
    </div>
    <p><a href="assigned-tasks.php">See all assigned tasks</a></p>

    <div class="notice">
      <h3>Notice</h3>
      <ul>
        <li>Take a photo after finishing every task.</li>
        <li>Wear safety vest and helmet when working on the road.</li>
        <li>Contact your department officer if you need more materials.</li>
      </ul>
    </div>
<?php require __DIR__ . "/footer.php"; ?>
