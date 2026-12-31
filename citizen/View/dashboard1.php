<?php
if (!isset($newReportType, $currentUser)) {
    header("Location: ../Controller/dashboard1.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Nagar Sheba</title>
  <link rel="stylesheet" href="../assets/dashboard1.css">
  <script src="../assets/dashboard1.js" defer></script>
</head>
<body>

  <header>
    <h1>Nagar Sheba</h1>
    <?php require __DIR__ . "/userbar.php"; ?>
    <hr>
  </header>

  <main data-new-type="<?php echo htmlspecialchars($newReportType, ENT_QUOTES, "UTF-8"); ?>"
        data-report-count="<?php echo (int) $reportCount; ?>">
    <h2>Dashboard</h2>
    <p>Welcome to Nagar Sheba. Choose an option below to get started.</p>

    <section>
      <h3>Create Report</h3>
      <p>Report a new issue or problem in your area.</p>
      <a href="create-report1.php">Go to Create Report</a>
    </section>

    <hr>

    <section>
      <h3>My Reports</h3>
      <p>View and track the reports you have submitted.</p>
      <a href="my-reports1.php">Go to My Reports</a>
    </section>

    <hr>

    <section>
      <h3>Feedbacks</h3>
      <p>See feedback and responses related to your reports.</p>
      <a href="feedbacks1.php">Go to Feedbacks</a>
    </section>
  </main>

  <footer>
    <hr>
    <p>&copy; Nagar Sheba</p>
  </footer>

</body>
</html>
