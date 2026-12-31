<?php
if (!isset($currentUser)) {
    exit;
}
?>
<p class="user-bar">
  <?php echo htmlspecialchars($currentUser["name"], ENT_QUOTES, "UTF-8"); ?>
  (<?php echo htmlspecialchars($currentUser["userType"], ENT_QUOTES, "UTF-8"); ?>)
  | <a href="logout.php">Logout</a>
</p>
