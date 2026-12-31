<?php
if (!isset($feedbackFilter, $currentUser)) {
    header("Location: ../Controller/feedbacks1.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedbacks - Nagar Sheba</title>
  <link rel="stylesheet" href="../assets/feedbacks1.css">
  <script src="../assets/ajax.js" defer></script>
  <script src="../assets/feedbacks1.js" defer></script>
</head>
<body>

  <header>
    <h1>Nagar Sheba</h1>
    <?php require __DIR__ . "/userbar.php"; ?>
    <hr>
  </header>

  <main data-filter="<?php echo htmlspecialchars($feedbackFilter, ENT_QUOTES, "UTF-8"); ?>">
    <h2>Feedbacks</h2>
    <p>Responses from officers about your reports appear here.</p>

    <div id="feedback-list">

      <p class="empty">No feedback received yet.</p>

    </div>

    <p>
      <a href="my-reports1.php">View My Reports</a> |
      <a href="dashboard1.php">Back to Dashboard</a>
    </p>
  </main>

  <footer>
    <hr>
    <p>&copy; Nagar Sheba</p>
  </footer>

</body>
</html>
