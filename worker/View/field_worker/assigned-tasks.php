<?php
require_once __DIR__ . "/../../auth.php";
requireWorker();
require_once __DIR__ . "/../../Model/Task.php";

$tasks = getOpenTasks($_SESSION["LoggedInId"]);

$pageTitle = "Assigned Tasks";
$activePage = "tasks";
require __DIR__ . "/header.php";
?>
    <h2>Assigned Tasks</h2>
    <p>These are the tasks you still have to finish.</p>

    <div class="filter">
      <label for="search">Search:</label>
      <input type="text" id="search" placeholder="ID, problem or location" autocomplete="off" oninput="searchTasks()">

      <label for="priority">Priority:</label>
      <select id="priority" autocomplete="off" onchange="searchTasks()">
        <option value="">All</option>
        <option value="High">High</option>
        <option value="Medium">Medium</option>
        <option value="Low">Low</option>
      </select>
    </div>

    <div class="table-area">
      <table>
        <thead>
          <tr>
            <th>Task ID</th>
            <th>Problem</th>
            <th>Location</th>
            <th>Priority</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="taskList">
          <?php foreach ($tasks as $task) { ?>
            <tr>
              <td>T<?= e($task["id"]) ?></td>
              <td><?= e($task["title"]) ?></td>
              <td><?= e($task["location"]) ?></td>
              <td><?= showPriority($task["priority"]) ?></td>
              <td><?= showDate($task["deadline"]) ?></td>
              <td><?= showStatus($task["status"]) ?></td>
              <td><a href="task-details.php?id=<?= e($task["id"]) ?>">View</a> |
                <a href="update-task.php?id=<?= e($task["id"]) ?>">Update</a></td>
            </tr>
          <?php } ?>
          <?php if (empty($tasks)) { ?>
            <tr><td colspan="7">No task found.</td></tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
<?php require __DIR__ . "/footer.php"; ?>
