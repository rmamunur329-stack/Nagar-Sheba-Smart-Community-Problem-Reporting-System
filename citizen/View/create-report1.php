<?php
if (!isset($errors, $csrfToken, $currentUser)) {
    header("Location: ../Controller/create-report1.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Report - Nagar Sheba</title>

  <link rel="stylesheet" href="../assets/create-report1.css">
  <script src="../assets/ajax.js" defer></script>
  <script src="../assets/create-report1.js" defer></script>
</head>
<body>

  <header>
    <h1>Nagar Sheba</h1>
    <?php require __DIR__ . "/userbar.php"; ?>
    <hr>
  </header>

  <main>
    <h2>Create Report</h2>
    <p>Choose the type of problem and describe it briefly.</p>

    <form action="create-report1.php" method="post" id="reportForm" novalidate>

      <input type="hidden" name="Csrf" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8"); ?>">

      <div class="form-box">

        <div class="left" id="leftCol">
          <h3>Type of Report</h3>

          <?php foreach ($reportTypes as $type): ?>
          <label class="option">
            <input type="radio" name="ReportType" value="<?php echo htmlspecialchars($type, ENT_QUOTES, "UTF-8"); ?>" required
              <?php if ($reportType === $type) echo "checked"; ?>>
            <?php echo htmlspecialchars($type, ENT_QUOTES, "UTF-8"); ?>
          </label>
          <?php endforeach; ?>
        </div>

        <div class="right">
          <h3>Location</h3>
          <input type="text" name="Location" id="location" maxlength="150" required
            placeholder="Road, area" value="<?php echo htmlspecialchars($location, ENT_QUOTES, "UTF-8"); ?>">
          <h3>Brief About the Report</h3>
          <textarea name="Details" id="details" placeholder="Describe the problem here..." required><?php
            echo htmlspecialchars($details, ENT_QUOTES, "UTF-8");
          ?></textarea>
          <div class="counter" id="counter"></div>
        </div>

        <div class="error-box" id="errorBox" role="alert"
          <?php if (!empty($errors)) echo 'style="display:block"'; ?>><?php echo htmlspecialchars(implode(" ", $errors), ENT_QUOTES, "UTF-8"); ?></div>

        <div class="submit-area">
          <button type="submit" id="submitBtn">Submit</button>
        </div>

      </div>

    </form>

    <p><a href="dashboard1.php">Back to Dashboard</a></p>
  </main>

  <footer>
    <hr>
    <p>&copy; Nagar Sheba</p>
  </footer>

</body>
</html>
