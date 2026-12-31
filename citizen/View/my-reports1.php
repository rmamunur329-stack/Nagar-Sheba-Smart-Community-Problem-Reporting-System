<?php
if (!isset($statusFilter, $currentUser)) {
    header("Location: ../Controller/my-reports1.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Reports - Nagar Sheba</title>
  <link rel="stylesheet" href="../assets/my-reports1.css">
  <script src="../assets/ajax.js" defer></script>
  <script src="../assets/my-reports1.js" defer></script>
</head>
<body>

  <header>
    <h1>Nagar Sheba</h1>
    <?php require __DIR__ . "/userbar.php"; ?>
    <hr>
  </header>

  <main data-status="<?php echo htmlspecialchars($statusFilter, ENT_QUOTES, "UTF-8"); ?>"
        data-search="<?php echo htmlspecialchars($searchText, ENT_QUOTES, "UTF-8"); ?>">
    <h2>My Reports</h2>
    <p>All the reports you have submitted are listed here.</p>

    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>No.</th>
            <th>Type</th>
            <th>Details</th>
            <th>Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="report-list">
          <tr>
            <td colspan="5" class="empty">No reports submitted yet.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <p>
      <a href="create-report1.php">Create a New Report</a> |
      <a href="dashboard1.php">Back to Dashboard</a>
    </p>
  </main>

  <footer>
    <hr>
    <p>&copy; Nagar Sheba</p>
  </footer>

</body>
</html>
