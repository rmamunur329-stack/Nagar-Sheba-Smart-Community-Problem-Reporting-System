<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> - Nagar Sheba</title>
  <link rel="stylesheet" href="../../assets/style.css">
  <script src="../../assets/script.js" defer></script>
</head>
<body>

  <div class="header">
    <h1>Nagar Sheba</h1>
    <p>Smart Community Problem Reporting System</p>
  </div>

  <div class="topnav">
    <a href="../../View/field_worker/dashboard.php"<?php if ($activePage === "dashboard") echo ' class="active"'; ?>>Dashboard</a>
    <a href="../../View/field_worker/assigned-tasks.php"<?php if ($activePage === "tasks") echo ' class="active"'; ?>>Assigned Tasks</a>
    <a href="../../View/field_worker/update-task.php"<?php if ($activePage === "update") echo ' class="active"'; ?>>Update Task</a>
    <a href="../../View/field_worker/task-history.php"<?php if ($activePage === "history") echo ' class="active"'; ?>>Task History</a>
    <form action="../../Controller/auth/logout.php" method="post">
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <button type="submit" class="logout">Logout</button>
    </form>
  </div>

  <div class="container">
