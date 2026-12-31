<?php
$pageTitle = $pageTitle ?? "Nagar Sheba";
$activePage = $activePage ?? "";
$navLinks = [
    "dashboard" => ["officer-dashboard.php", "Dashboard"],
    "review" => ["review-reports.php", "Review Reports"],
    "assign" => ["assign-worker.php", "Assign Worker"],
    "verify" => ["verify-resolution.php", "Verify Resolution"],
    "department" => ["department-reports.php", "Department Reports"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> - Nagar Sheba</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

  <div class="header">
    <h1>Nagar Sheba</h1>
    <p>Officer Panel - <?= e(departmentName($_SESSION["Department"] ?? "")) ?> Department</p>
  </div>

  <div class="topnav">
    <?php foreach ($navLinks as $key => $link) { ?>
      <a href="<?= $link[0] ?>" <?php if ($activePage === $key) echo 'class="active"'; ?>><?= $link[1] ?></a>
    <?php } ?>
    <form action="../Controller/logout.php" method="post" class="logout">
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <span>Hi, <?= e($_SESSION["LoggedInName"] ?? "") ?></span>
      <button type="submit">Logout</button>
    </form>
  </div>

  <div class="container">
