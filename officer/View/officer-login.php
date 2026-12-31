<?php
require_once __DIR__ . "/../auth.php";
if (isOfficer()) {
    header("Location: officer-dashboard.php");
    exit;
}
$loginError = $_SESSION["LoginError"] ?? "";
$loginMessage = $_SESSION["LoginMessage"] ?? "";
$officerId = $_SESSION["LoginOfficerId"] ?? textInput($_COOKIE, "RememberedOfficerId");
unset($_SESSION["LoginError"], $_SESSION["LoginMessage"], $_SESSION["LoginOfficerId"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Officer Login - Nagar Sheba</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="register-page">

  <div class="header">
    <h1>Nagar Sheba</h1>
    <h3>Smart Community Problem Reporting System</h3>
  </div>

  <div class="container">
    <h2>Officer Login</h2>
    <p class="error"><?= e($loginError) ?></p>
    <p class="success"><?= e($loginMessage) ?></p>

    <form action="../Controller/officerLogin.php" method="post"
          onsubmit="return validateLogin()" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <table class="form-table">
        <tr>
          <td><label for="officerid">Officer ID:</label></td>
          <td><input type="text" id="officerid" name="officerid" size="30" maxlength="20"
                     value="<?= e($officerId) ?>" placeholder="e.g. OFF-1001"></td>
        </tr>
        <tr>
          <td><label for="password">Password:</label></td>
          <td><input type="password" id="password" name="password" size="30" maxlength="72"></td>
        </tr>
        <tr>
          <td colspan="2" class="full">
            <input type="checkbox" id="remember" name="remember" value="yes"
                   <?php if ($officerId !== "") echo "checked"; ?>>
            <label for="remember">Remember my Officer ID</label>
          </td>
        </tr>
        <tr>
          <td colspan="2" class="full buttons">
            <input type="submit" id="submitBtn" value="Login" class="btn">
          </td>
        </tr>
      </table>
    </form>

    <p id="message"></p>

    <p>
      New officer?
      <a href="officer-register.php">Create an account</a> |
      <a href="../../index.php">Home</a>
    </p>
  </div>

  <div class="footer">
    <p>&copy; 2026 Nagar Sheba. All rights reserved.</p>
  </div>

  <script src="../assets/validation.js"></script>

</body>
</html>
