<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Setting.php";
$errors = $errors ?? [];
$settings = $settings ?? getSettings();
$currentPage = "system-settings.php";
require __DIR__ . "/header.php";
?>
<h2>System Settings</h2>
<p class="error" id="jsErrors"></p>
<p class="error"><?= e($errors["Form"] ?? "") ?></p>
<form class="card" action="../Controller/settingsValidation.php" method="post"
    enctype="multipart/form-data" onsubmit="return validateSettingsForm()" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>Site name *
        <input type="text" id="SiteName" name="SiteName" maxlength="100"
            value="<?= e($settings["site_name"]) ?>">
    </label>
    <span class="error"><?= e($errors["SiteName"] ?? "") ?></span>
    <label>Contact email *
        <input type="email" id="ContactEmail" name="ContactEmail" maxlength="254"
            value="<?= e($settings["contact_email"]) ?>">
    </label>
    <span class="error"><?= e($errors["ContactEmail"] ?? "") ?></span>
    <label>Contact phone (optional)
        <input type="text" name="ContactPhone" maxlength="20"
            value="<?= e($settings["contact_phone"]) ?>">
    </label>
    <span class="error"><?= e($errors["ContactPhone"] ?? "") ?></span>
    <label>Address (optional)
        <textarea name="Address" maxlength="255"><?= e($settings["address"]) ?></textarea>
    </label>
    <span class="error"><?= e($errors["Address"] ?? "") ?></span>
    <label class="check">
        <input type="checkbox" name="AllowRegistration" value="yes"
            <?php if ($settings["allow_registration"] === "yes") echo "checked"; ?>>
        Allow new citizens to register
    </label>
    <label class="check">
        <input type="checkbox" name="MaintenanceMode" value="yes"
            <?php if ($settings["maintenance_mode"] === "yes") echo "checked"; ?>>
        Maintenance mode for the public site
    </label>
    <?php if (hasUpload($settings["logo"])) { ?>
        <p><b>Current logo</b></p>
        <img class="logo" alt="Current logo"
            src="../Controller/photo.php?file=<?= e($settings["logo"]) ?>">
        <button class="danger" type="submit" form="DeleteLogo">Delete Logo</button>
    <?php } ?>
    <label><?= hasUpload($settings["logo"]) ? "Change logo" : "Logo" ?> (optional, JPG/PNG, max 2 MB)
        <input type="file" name="SiteLogo" accept="image/jpeg,image/png">
    </label>
    <span class="error"><?= e($errors["SiteLogo"] ?? "") ?></span>
    <button type="submit">Save Settings</button>
</form>
<form id="DeleteLogo" action="../Controller/deleteLogo.php" method="post"
    onsubmit="return confirm('Delete the logo?')">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
</form>
<?php require __DIR__ . "/footer.php"; ?>
