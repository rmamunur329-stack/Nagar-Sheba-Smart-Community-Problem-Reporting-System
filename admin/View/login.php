<?php
require_once __DIR__ . "/../auth.php";
$loginError = $_SESSION["LoginError"] ?? "";
$loginMessage = $_SESSION["LoginMessage"] ?? "";
$userUsername = $_SESSION["LoginUsername"] ??
    textInput($_COOKIE, "NagarShebaUsername");
$userRole = $_SESSION["LoginRole"] ?? "citizen";
unset($_SESSION["LoginError"], $_SESSION["LoginMessage"],
    $_SESSION["LoginUsername"], $_SESSION["LoginRole"]);
require __DIR__ . "/header.php";
?>
<h2>Login</h2>
<p class="error"><?= e($loginError) ?></p>
<p><?= e($loginMessage) ?></p>
<form class="card" action="../Controller/loginValidation.php" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>Login as
        <select name="UserRole">
            <?php foreach (getRoles() as $role => $roleText) { ?>
                <option value="<?= $role ?>"
                    <?php if ($userRole === $role) echo "selected"; ?>><?= e($roleText) ?></option>
            <?php } ?>
        </select>
    </label>
    <label>Username
        <input type="text" name="UserUsername" value="<?= e($userUsername) ?>">
    </label>
    <label>Password
        <input type="password" id="LoginPassword" name="UserPassword">
    </label>
    <label class="check">
        <input type="checkbox" id="ShowPassword">
        Show password
    </label>
    <label class="check">
        <input type="checkbox" name="RememberUsername" value="yes">
        Remember my username
    </label>
    <button type="submit">Login</button>
</form>
<p>No account? <a href="../View/register.php">Register</a></p>
<?php require __DIR__ . "/footer.php"; ?>
