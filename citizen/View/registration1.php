<?php
if (!isset($errors, $csrfToken)) {
    header("Location: ../Controller/registration1.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Registration</title>
  <link rel="stylesheet" href="../assets/registration1.css">
  <script src="../assets/ajax.js" defer></script>
  <script src="../assets/registration1.js" defer></script>
</head>
<body>

<div>
  <p>
  <h4 align="center">Please Start</h4></div><h1 align="center"> Registration</h1><div>
  </p></div>

<form action="registration1.php" method="post" align="center" novalidate>
  <input type="hidden" name="Csrf" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8"); ?>">
  <div class="field-error" id="error-form" role="alert"
    <?php if (isset($errors["Form"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["Form"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
  <div>
  <label for="name">Name:</label>
    <input type="text" id="name" name="Name" required
      value="<?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>"
      <?php if (isset($errors["Name"])) echo 'aria-invalid="true"'; ?>>
    <div class="field-error" id="error-name" role="alert"
      <?php if (isset($errors["Name"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["Name"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
  </div>
  <br>

  <div>
  <label for="nid">NID no.: </label>
    <input type="number" id="nid" name="Nid" required
      value="<?php echo htmlspecialchars($nid, ENT_QUOTES, "UTF-8"); ?>"
      <?php if (isset($errors["Nid"])) echo 'aria-invalid="true"'; ?>>
    <div class="field-error" id="error-nid" role="alert"
      <?php if (isset($errors["Nid"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["Nid"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
  </div>
  <br>

  <div>
  <label for="division">Division:</label>
    <select name="Division" id="division"
      <?php if (isset($errors["Division"])) echo 'aria-invalid="true"'; ?>>
      <option value="">-- Select Division --</option>
      <?php foreach ($divisions as $divisionName): ?>
      <option value="<?php echo htmlspecialchars($divisionName, ENT_QUOTES, "UTF-8"); ?>"
        <?php if ($division === $divisionName) echo "selected"; ?>><?php echo htmlspecialchars($divisionName, ENT_QUOTES, "UTF-8"); ?></option>
      <?php endforeach; ?>
    </select>
    <div class="field-error" id="error-division" role="alert"
      <?php if (isset($errors["Division"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["Division"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
  </div>
  <br>

  <div>
  <label for="District">District: </label>
    <select id="District" name="District"
      data-selected="<?php echo htmlspecialchars($district, ENT_QUOTES, "UTF-8"); ?>"
      <?php if (isset($errors["District"])) echo 'aria-invalid="true"'; ?>>
      <option value="">-- Select District --</option>
    </select>
    <div class="field-error" id="error-District" role="alert"
      <?php if (isset($errors["District"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["District"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
  </div>
  <br>

  <div>
  <label for="UT">Upazila/Thana: </label>
    <select id="UT" name="Upazila"
      data-selected="<?php echo htmlspecialchars($upazila, ENT_QUOTES, "UTF-8"); ?>"
      <?php if (isset($errors["Upazila"])) echo 'aria-invalid="true"'; ?>>
      <option value="">-- Select Upazila/Thana --</option>
    </select>
    <div class="field-error" id="error-UT" role="alert"
      <?php if (isset($errors["Upazila"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["Upazila"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
  </div>
  <br>

  <div>
<label for="userType">User</label>
<select id="userType" name="UserType"
  <?php if (isset($errors["UserType"])) echo 'aria-invalid="true"'; ?>>
<option value="Select User">User Type</option>
<option value="Citizen" <?php if ($userType === "Citizen") echo "selected"; ?>>Citizen</option>
<option value="Officer" data-url="<?php echo Login::$otherRegistrations["Officer"]; ?>" <?php if ($userType === "Officer") echo "selected"; ?>>Officer</option>
<option value="Field Worker" data-url="<?php echo Login::$otherRegistrations["Field Worker"]; ?>" <?php if ($userType === "Field Worker") echo "selected"; ?>> Field Worker</option>
<option value="Administrator" data-url="<?php echo Login::$otherRegistrations["Administrator"]; ?>" <?php if ($userType === "Administrator") echo "selected"; ?>>Administrator</option>
</select>
<div class="field-error" id="error-userType" role="alert"
  <?php if (isset($errors["UserType"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["UserType"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
 <div><br>
 <input type="submit" value="Register" class="btn">
  </div>

  </div>
</form>

<p align="center">
  <a href="login1.php">Login</a> |
  <a href="../../index.php">Home</a>
</p>

</body>
</html>
