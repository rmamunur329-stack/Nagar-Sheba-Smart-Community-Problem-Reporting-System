<?php
require_once __DIR__ . "/../../auth.php";
require_once __DIR__ . "/../../Model/Worker.php";

if (isWorker()) {
    header("Location: ../field_worker/dashboard.php");
    exit;
}

$errors = $_SESSION["LoginErrors"] ?? [];
$message = $_SESSION["LoginMessage"] ?? "";
$departmentId = $_SESSION["LoginDepartment"] ?? 0;
$rememberedWorker = textInput($_COOKIE, "RememberedWorker");
$workerLogin = $_SESSION["LoginWorker"] ?? $rememberedWorker;
unset($_SESSION["LoginErrors"], $_SESSION["LoginMessage"],
    $_SESSION["LoginDepartment"], $_SESSION["LoginWorker"]);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Field Worker Login - Nagar Sheba</title>
</head>
<body>

<center>
  <h1>Nagar Sheba</h1>
  <h3>Smart Community Problem Reporting System</h3>
</center>

<hr>

<center>
  <h2>Field Worker Login</h2>
  <p>Please log in to view and update your assigned tasks.</p>
  <p style="color:green"><?= e($message) ?></p>
  <p style="color:red"><?= e($errors["form"] ?? "") ?></p>

  <form action="../../Controller/auth/loginValidation.php" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <table border="1" cellpadding="10" cellspacing="0">

      <tr>
        <td><label for="workerid">Worker ID / Email:</label></td>
        <td>
          <input type="text" id="workerid" name="workerid" size="30" required value="<?= e($workerLogin) ?>">
          <span style="color:red"><?= e($errors["workerid"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td><label for="password">Password:</label></td>
        <td>
          <input type="password" id="password" name="password" size="30" required>
          <span style="color:red"><?= e($errors["password"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td><label for="department">Department:</label></td>
        <td>
          <select id="department" name="department">
            <option value="">-- Select Department --</option>
            <?php foreach (getDepartments() as $department) { ?>
              <option value="<?= e($department["id"]) ?>"
                <?php if ($department["id"] == $departmentId) echo "selected"; ?>>
                <?= e($department["name"]) ?></option>
            <?php } ?>
          </select>
          <span style="color:red"><?= e($errors["department"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td colspan="2">
          <input type="checkbox" id="remember" name="remember" value="yes"
            <?php if ($rememberedWorker !== "") echo "checked"; ?>>
          <label for="remember">Remember me</label>
        </td>
      </tr>

      <tr>
        <td colspan="2" align="center">
          <input type="submit" value="Login">
          <input type="reset" value="Clear">
        </td>
      </tr>

    </table>

  </form>

  <br>
  <a href="#">Forgot Password?</a>
  <br><br>

  <p>
    Not a field worker?
    <a href="../../../citizen/Controller/login1.php">Citizen Login</a> |
    <a href="../../../officer/View/officer-login.php">Officer Login</a> |
    <a href="../../../admin/View/login.php">Admin Login</a>
  </p>

  <p>
    Need an account? Contact your Department Officer or
    <a href="register.php">Register here</a>.
  </p>

  <p><a href="../../../index.php">Back to Home</a></p>
</center>

<hr>

<center>
  <p>&copy; 2026 Nagar Sheba. All rights reserved.</p>
</center>

</body>
</html>
