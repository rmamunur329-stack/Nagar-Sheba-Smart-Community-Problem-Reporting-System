<?php
$parts = [
    ["Citizen", "Report a problem and follow its progress.",
        "citizen/Controller/login1.php", "citizen/Controller/registration1.php"],
    ["Department Officer", "Review reports, assign workers and verify the work.",
        "officer/View/officer-login.php", "officer/View/officer-register.php"],
    ["Field Worker", "See assigned tasks and update the work.",
        "worker/View/auth/login.php", "worker/View/auth/register.php"],
    ["Administrator", "Manage users, departments, categories and settings.",
        "admin/View/login.php", "admin/View/register.php"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nagar Sheba</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; line-height: 1.5; background: #f4f7fb; color: #333; }
        header, footer { background: #243a63; color: white; text-align: center; padding: 20px; }
        header h1, header p { margin: 0; }
        main { max-width: 1000px; margin: 0 auto; padding: 30px 20px; }
        .parts { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; }
        .part { padding: 20px; background: white; border: 1px solid #d5dce8; border-top: 4px solid #243a63; border-radius: 8px; }
        .part h2 { margin: 0; font-size: 20px; color: #243a63; }
        .part a { display: inline-block; margin-right: 12px; color: #2457a7; font-weight: bold; }
    </style>
</head>
<body>
<header>
    <h1>Nagar Sheba</h1>
    <p>Smart Community Problem Reporting System</p>
</header>
<main>
    <div class="parts">
        <?php foreach ($parts as $part) { ?>
            <div class="part">
                <h2><?= $part[0] ?></h2>
                <p><?= $part[1] ?></p>
                <a href="<?= $part[2] ?>">Login</a>
                <a href="<?= $part[3] ?>">Register</a>
            </div>
        <?php } ?>
    </div>
</main>
<footer>&copy; 2026 Nagar Sheba. All rights reserved.</footer>
</body>
</html>
