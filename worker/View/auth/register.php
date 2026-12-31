<?php
require_once __DIR__ . "/../../auth.php";
require_once __DIR__ . "/../../Model/Worker.php";

$errors = $errors ?? [];
$name = $name ?? "";
$workerId = $workerId ?? "";
$email = $email ?? "";
$phone = $phone ?? "";
$gender = $gender ?? "";
$departmentId = $departmentId ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Field Worker Registration - Nagar Sheba</title>
  <script src="../../assets/script.js" defer></script>
</head>
<body>

<center>
  <h1>Nagar Sheba</h1>
  <h3>Smart Community Problem Reporting System</h3>
</center>

<hr>

<center>
  <h2>Field Worker Registration</h2>
  <p>All fields are required.</p>
  <p style="color:red"><?= e($errors["form"] ?? "") ?></p>

  <form action="../../Controller/auth/registerValidation.php" method="post"
    onsubmit="return validateRegister()" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <table border="1" cellpadding="10" cellspacing="0">

      <tr>
        <td><label for="name">Name:</label></td>
        <td>
          <input type="text" id="name" name="name" size="30" maxlength="100" value="<?= e($name) ?>">
          <span class="error" id="nameError" style="color:red"><?= e($errors["name"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td><label for="workerid">Worker ID:</label></td>
        <td>
          <input type="text" id="workerid" name="workerid" size="30" maxlength="20" placeholder="FW-210"
            value="<?= e($workerId) ?>" onblur="checkExists('workerid')">
          <span class="error" id="workeridError" style="color:red"><?= e($errors["workerid"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td><label for="email">Email:</label></td>
        <td>
          <input type="email" id="email" name="email" size="30" maxlength="254"
            value="<?= e($email) ?>" onblur="checkExists('email')">
          <span class="error" id="emailError" style="color:red"><?= e($errors["email"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td><label for="phone">Phone:</label></td>
        <td>
          <input type="text" id="phone" name="phone" size="30" maxlength="11" value="<?= e($phone) ?>">
          <span class="error" id="phoneError" style="color:red"><?= e($errors["phone"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td>Gender:</td>
        <td>
          <?php foreach (["male", "female", "other"] as $option) { ?>
            <label><input type="radio" name="gender" value="<?= $option ?>"
              <?php if ($gender === $option) echo "checked"; ?>>
              <?= ucfirst($option) ?></label>
          <?php } ?>
          <span class="error" id="genderError" style="color:red"><?= e($errors["gender"] ?? "") ?></span>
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
          <span class="error" id="departmentError" style="color:red"><?= e($errors["department"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td><label for="password">Password:</label></td>
        <td>
          <input type="password" id="password" name="password" size="30" maxlength="72">
          <span class="error" id="passwordError" style="color:red"><?= e($errors["password"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td><label for="confirmPassword">Confirm Password:</label></td>
        <td>
          <input type="password" id="confirmPassword" name="confirmPassword" size="30" maxlength="72">
          <span class="error" id="confirmPasswordError" style="color:red"><?= e($errors["confirmPassword"] ?? "") ?></span>
        </td>
      </tr>

      <tr>
        <td colspan="2" align="center">
          <input type="submit" value="Register">
          <input type="reset" value="Clear">
        </td>
      </tr>

    </table>

  </form>

  <p>Already have an account? <a href="../../View/auth/login.php">Login here</a>.</p>
</center>

<hr>

<center>
  <p>&copy; 2026 Nagar Sheba. All rights reserved.</p>
</center>

</body>
</html>
