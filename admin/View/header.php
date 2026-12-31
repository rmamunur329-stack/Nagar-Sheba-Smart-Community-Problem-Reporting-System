<?php
require_once __DIR__ . "/../Model/Setting.php";
$siteSettings = getSettings();
$pages = ["dashboard.php" => "Dashboard"];
if (isAdmin()) {
    $pages += [
        "manage-users.php" => "Users",
        "manage-departments.php" => "Departments",
        "manage-categories.php" => "Categories",
        "audit-logs.php" => "Audit Logs",
        "system-settings.php" => "Settings"
    ];
}
$currentPage = $currentPage ?? "";
$pageMessage = $_SESSION["PageMessage"] ?? "";
unset($_SESSION["PageMessage"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($siteSettings["site_name"]) ?></title>
    <link rel="stylesheet" href="../assets/style.css?v=6">
    <script src="../assets/validation.js?v=5" defer></script>
</head>
<body>
<header>
    <?php if (isAdmin() && hasUpload($siteSettings["logo"])) { ?>
        <img class="logo" alt="Logo"
            src="../Controller/photo.php?file=<?= e($siteSettings["logo"]) ?>">
    <?php } ?>
    <h1><?= e($siteSettings["site_name"]) ?></h1>
    <p>Smart Community Reporting System</p>
</header>
<nav>
    <?php if (isset($_SESSION["LoggedInId"])) { ?>
    <?php foreach ($pages as $file => $title) { ?>
        <?php if ($file === "manage-users.php") { ?>
            <details class="dropdown" id="UsersMenu">
                <summary <?php if ($file === $currentPage) echo 'class="current"'; ?>>Users</summary>
                <div>
                    <a href="../View/manage-users.php">All Users</a>
                    <?php foreach (getRoles() as $menuRole => $menuText) { ?>
                        <a href="../View/manage-users.php?role=<?= $menuRole ?>"><?= e($menuText) ?></a>
                    <?php } ?>
                    <a href="../View/invite-admin.php">Invite Admin</a>
                </div>
            </details>
            <?php continue; ?>
        <?php } ?>
        <a href="../View/<?= $file ?>"
            <?php if ($file === $currentPage) echo 'class="current"'; ?>><?= $title ?></a>
    <?php } ?>
    <form action="../Controller/logout.php" method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <button type="submit">Logout</button>
    </form>
    <?php } else { ?>
        <a href="../../index.php">Home</a>
        <a href="../View/register.php">Registration</a>
        <a href="../View/login.php">Login</a>
    <?php } ?>
</nav>
<main>
<?php if ($pageMessage !== "") { ?>
    <p class="message"><?= e($pageMessage) ?></p>
<?php } ?>
