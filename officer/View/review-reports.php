<?php
require_once __DIR__ . "/../auth.php";
requireOfficer();
require_once __DIR__ . "/../Model/Report.php";

$department = $_SESSION["Department"];
$keyword = textInput($_GET, "keyword");
$category = textInput($_GET, "category");
$status = textInput($_GET, "status");

$statuses = ["pending", "info_needed", "accepted", "assigned", "in_progress",
    "awaiting_verification", "resolved", "rejected"];
$categories = getCategories($department);

$searchError = "";
if ($keyword !== "" && mb_strlen($keyword) < 2) {
    $searchError = "Keyword needs at least 2 characters.";
    $keyword = "";
}
if (mb_strlen($keyword) > 100) {
    $keyword = mb_substr($keyword, 0, 100);
}
if ($status !== "" && !in_array($status, $statuses, true)) {
    $status = "";
}
if ($category !== "" && !in_array($category, $categories, true)) {
    $category = "";
}
$reports = searchReports($department, $keyword, $category, $status);

$pageTitle = "Review Reports";
$activePage = "review";
require __DIR__ . "/header.php";
?>
    <h2>Review Reports</h2>
    <p>Check the reports submitted by citizens in your department.</p>

    <form action="review-reports.php" method="get" onsubmit="return validateSearch()" novalidate>
      <fieldset>
        <legend>Search Reports</legend>
        <label for="keyword">Keyword:</label>
        <input type="text" id="keyword" name="keyword" maxlength="100"
               placeholder="Title or location" value="<?= e($keyword) ?>" autocomplete="off">

        <label for="category">Category:</label>
        <select id="category" name="category">
          <option value="">All</option>
          <?php foreach ($categories as $item) { ?>
            <option value="<?= e($item) ?>" <?php if ($category === $item) echo "selected"; ?>><?= e($item) ?></option>
          <?php } ?>
        </select>

        <label for="status">Status:</label>
        <select id="status" name="status">
          <option value="">All</option>
          <?php foreach ($statuses as $item) { ?>
            <option value="<?= $item ?>" <?php if ($status === $item) echo "selected"; ?>><?= e(statusLabel($item)) ?></option>
          <?php } ?>
        </select>

        <button type="submit">Search</button>
        <a href="review-reports.php">Show all</a>
      </fieldset>
    </form>

    <p id="message" class="error"><?= e($searchError) ?></p>
    <div id="liveResults" aria-live="polite"></div>

    <table class="data">
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Location</th>
        <th>Date</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
      <?php foreach ($reports as $row) { ?>
        <tr>
          <td>R<?= e($row["id"]) ?></td>
          <td><?= e($row["title"]) ?></td>
          <td><?= e($row["category"]) ?></td>
          <td><?= e($row["location"]) ?></td>
          <td><?= e($row["created_at"]) ?></td>
          <td><?= e(ucfirst($row["priority"])) ?></td>
          <td><span class="<?= statusClass($row["status"]) ?>"><?= e(statusLabel($row["status"])) ?></span></td>
          <td>
            <?php if ($row["status"] === "awaiting_verification") { ?>
              <a href="verify-resolution.php?id=<?= e($row["id"]) ?>">Verify</a>
            <?php } else { ?>
              <a href="report-details.php?id=<?= e($row["id"]) ?>">View</a>
            <?php } ?>
            <?php if (in_array($row["status"], ["pending", "accepted"], true)) { ?>
              | <a href="assign-worker.php?id=<?= e($row["id"]) ?>">Assign</a>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
      <?php if (count($reports) === 0) { ?>
        <tr><td colspan="8">No reports match your search.</td></tr>
      <?php } ?>
    </table>
<?php require __DIR__ . "/footer.php"; ?>
