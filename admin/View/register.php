<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Setting.php";
$errors = $errors ?? [];
$userName = $userName ?? "";
$userUsername = $userUsername ?? "";
$userEmail = $userEmail ?? "";
$userPhone = $userPhone ?? "";
$referralCode = $referralCode ?? "";
$registrationOpen = getSettings()["allow_registration"] === "yes";
require __DIR__ . "/header.php";
?>
<h2>Registration</h2>
<?php if (!$registrationOpen) { ?>
    <p class="error">Citizen registration is closed at the moment. Only a new
        admin with a referral code can register.</p>
<?php } ?>
<p class="error" id="jsErrors"></p>
<p class="error"><?= e($errors["Form"] ?? "") ?></p>
<form class="card" action="../Controller/validate.php" method="post"
    enctype="multipart/form-data" onsubmit="return validateRegisterForm()" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>Name *
        <input type="text" id="UserName" name="UserName" maxlength="100"
            value="<?= e($userName) ?>">
    </label>
    <span class="error"><?= e($errors["UserName"] ?? "") ?></span>
    <label>Username *
        <input type="text" id="UserUsername" name="UserUsername"
            maxlength="50" value="<?= e($userUsername) ?>">
    </label>
    <span id="usernameMessage"></span>
    <span class="error"><?= e($errors["UserUsername"] ?? "") ?></span>
    <label>Email *
        <input type="email" id="UserEmail" name="UserEmail" maxlength="254"
            value="<?= e($userEmail) ?>">
    </label>
    <span class="error"><?= e($errors["UserEmail"] ?? "") ?></span>
    <label>Phone (optional)
        <input type="text" name="UserPhone" maxlength="20"
            value="<?= e($userPhone) ?>">
    </label>
    <span class="error"><?= e($errors["UserPhone"] ?? "") ?></span>
    <label>Password *
        <input type="password" id="UserPassword" name="UserPassword"
            maxlength="72">
    </label>
    <span class="error"><?= e($errors["UserPassword"] ?? "") ?></span>
    <label>Referral Code (<?= $registrationOpen ? "only for new admins" : "required" ?>)
        <input type="text" name="ReferralCode" maxlength="12"
            autocomplete="off" value="<?= e($referralCode) ?>">
    </label>
    <span class="error"><?= e($errors["ReferralCode"] ?? "") ?></span>
    <label>Photo (optional, JPG/PNG, max 2 MB)
        <input type="file" name="UserPhoto" accept="image/jpeg,image/png">
    </label>
    <span class="error"><?= e($errors["UserPhoto"] ?? "") ?></span>
    <button type="submit">Register</button>
</form>
<?php require __DIR__ . "/footer.php"; ?>
