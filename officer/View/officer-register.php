<?php
require_once __DIR__ . "/../auth.php";
$errors = $errors ?? [];
$fullname = $fullname ?? "";
$officerId = $officerId ?? "";
$email = $email ?? "";
$phone = $phone ?? "";
$dob = $dob ?? "";
$gender = $gender ?? "";
$department = $department ?? "";
$designation = $designation ?? "assistant";
$address = $address ?? "";

$departments = getDepartments();
$designations = ["assistant" => "Assistant Officer", "senior" => "Senior Officer",
    "chief" => "Chief Officer"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Officer Registration - Nagar Sheba</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="register-page">

  <div class="header">
    <h1>Nagar Sheba</h1>
    <h3>Smart Community Problem Reporting System</h3>
  </div>

  <div class="container">
    <h2>Officer Registration</h2>
    <p>Fill in the form below to create your department officer account.</p>
    <p class="error"><?= e($errors["Form"] ?? "") ?></p>

    <form action="../Controller/officerRegister.php" method="post"
          enctype="multipart/form-data" onsubmit="return validateRegister()" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

      <table class="form-table">

        <tr>
          <td><label for="fullname">Full Name:</label></td>
          <td><input type="text" id="fullname" name="fullname" size="30" maxlength="100"
                     placeholder="Enter your full name" value="<?= e($fullname) ?>" required>
              <span class="error"><?= e($errors["fullname"] ?? "") ?></span></td>
        </tr>

        <tr>
          <td><label for="officerid">Officer ID:</label></td>
          <td><input type="text" id="officerid" name="officerid" size="30" maxlength="20"
                     placeholder="e.g. OFF-1002" value="<?= e($officerId) ?>" required>
              <span id="officerIdMessage"></span>
              <span class="error"><?= e($errors["officerid"] ?? "") ?></span></td>
        </tr>

        <tr>
          <td><label for="email">Official Email:</label></td>
          <td><input type="email" id="email" name="email" size="30" maxlength="254"
                     placeholder="Enter your email" value="<?= e($email) ?>" required>
              <span id="emailMessage"></span>
              <span class="error"><?= e($errors["email"] ?? "") ?></span></td>
        </tr>

        <tr>
          <td><label for="phone">Phone:</label></td>
          <td><input type="text" id="phone" name="phone" size="30" maxlength="11"
                     placeholder="01XXXXXXXXX" value="<?= e($phone) ?>" required>
              <span class="error"><?= e($errors["phone"] ?? "") ?></span></td>
        </tr>

        <tr>
          <td><label for="dob">Date of Birth:</label></td>
          <td><input type="date" id="dob" name="dob" value="<?= e($dob) ?>">
              <span class="error"><?= e($errors["dob"] ?? "") ?></span></td>
        </tr>

        <tr>
          <td><label for="male">Gender:</label></td>
          <td>
            <input type="radio" id="male" name="gender" value="male"
                   <?php if ($gender === "male") echo "checked"; ?>>
            <label for="male">Male</label>

            <input type="radio" id="female" name="gender" value="female"
                   <?php if ($gender === "female") echo "checked"; ?>>
            <label for="female">Female</label>
            <span class="error"><?= e($errors["gender"] ?? "") ?></span>
          </td>
        </tr>

        <tr>
          <td><label for="department">Department:</label></td>
          <td>
            <select id="department" name="department" required>
              <option value=""> Select Department </option>
              <?php foreach ($departments as $value => $label) { ?>
                <option value="<?= $value ?>" <?php if ($department === $value) echo "selected"; ?>><?= e($label) ?></option>
              <?php } ?>
            </select>
            <span class="error"><?= e($errors["department"] ?? "") ?></span>
          </td>
        </tr>

        <tr>
          <td><label for="designation">Designation:</label></td>
          <td>
            <select id="designation" name="designation">
              <?php foreach ($designations as $value => $label) { ?>
                <option value="<?= $value ?>" <?php if ($designation === $value) echo "selected"; ?>><?= $label ?></option>
              <?php } ?>
            </select>
            <span class="error"><?= e($errors["designation"] ?? "") ?></span>
          </td>
        </tr>

        <tr>
          <td><label for="address">Office Address:</label></td>
          <td><textarea id="address" name="address" rows="4" cols="29" maxlength="255"><?= e($address) ?></textarea>
              <span class="error"><?= e($errors["address"] ?? "") ?></span></td>
        </tr>

        <tr>
          <td><label for="password">Password:</label></td>
          <td><input type="password" id="password" name="password" size="30" maxlength="72"
                     placeholder="Enter your password" required>
              <span class="error"><?= e($errors["password"] ?? "") ?></span></td>
        </tr>

        <tr>
          <td><label for="confirm">Confirm Password:</label></td>
          <td><input type="password" id="confirm" name="confirm" size="30" maxlength="72"
                     placeholder="Enter password again" required>
              <span class="error"><?= e($errors["confirm"] ?? "") ?></span></td>
        </tr>

        <tr>
          <td><label for="idcard">Office ID Card:</label></td>
          <td><input type="file" id="idcard" name="idcard" accept="image/jpeg,image/png">
              <br><small>JPG or PNG, max 2 MB</small>
              <span class="error"><?= e($errors["idcard"] ?? "") ?></span></td>
        </tr>

        <tr>
          <td colspan="2" class="full">
            <input type="checkbox" id="terms" name="terms" value="yes" required>
            <label for="terms">I confirm that the information is correct and I agree to the terms</label>
            <span class="error"><?= e($errors["terms"] ?? "") ?></span>
          </td>
        </tr>

        <tr>
          <td colspan="2" class="full buttons">
            <input type="submit" id="submitBtn" value="Register" class="btn">
            <input type="reset" value="Clear" class="btn btn-red">
          </td>
        </tr>

      </table>

    </form>

    <p id="message"></p>

    <br>
    <p>
      Already have an account?
      <a href="officer-login.php">Officer Login</a>
    </p>
  </div>

  <div class="footer">
    <p>&copy; 2026 Nagar Sheba. All rights reserved.</p>
  </div>

  <script src="../assets/validation.js"></script>

</body>
</html>
