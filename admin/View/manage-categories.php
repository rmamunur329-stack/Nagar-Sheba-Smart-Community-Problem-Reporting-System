<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Category.php";
require_once __DIR__ . "/../Model/Department.php";
$errors = $errors ?? [];
$editId = $editId ?? idInput($_GET, "edit");
if (!isset($categoryName)) {
    $category = $editId ? getCategory($editId) : null;
    if ($editId && !$category) { die("Category not found."); }
    $categoryName = $category["name"] ?? "";
    $categoryDepartment = $category["department_id"] ?? 0;
    $categoryDescription = $category["description"] ?? "";
    $categoryStatus = $category["status"] ?? "active";
    $categoryIcon = $category["icon"] ?? "";
}
$search = textInput($_GET, "search");
$result = getCategories($search);
$departments = getDepartments();
$currentPage = "manage-categories.php";
require __DIR__ . "/header.php";
?>
<h2>Manage Categories</h2>
<h3><?= $editId ? "Edit Category" : "Add Category" ?></h3>
<p class="error" id="jsErrors"></p>
<p class="error"><?= e($errors["Form"] ?? "") ?></p>
<form class="card" action="../Controller/categoryValidation.php" method="post"
    enctype="multipart/form-data" onsubmit="return validateCategoryForm()" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="id" value="<?= e($editId) ?>">
    <label>Name *
        <input type="text" id="CategoryName" name="CategoryName"
            maxlength="100" value="<?= e($categoryName) ?>">
    </label>
    <span class="error"><?= e($errors["CategoryName"] ?? "") ?></span>
    <label>Department *
        <select id="CategoryDepartment" name="CategoryDepartment">
            <option value="">Select a department</option>
            <?php while ($row = $departments->fetch_assoc()) { ?>
                <option value="<?= e($row["id"]) ?>"
                    <?php if ((int) $categoryDepartment === (int) $row["id"]) echo "selected"; ?>>
                    <?= e($row["name"]) ?></option>
            <?php } ?>
        </select>
    </label>
    <span class="error"><?= e($errors["CategoryDepartment"] ?? "") ?></span>
    <label>Description (optional)
        <textarea name="CategoryDescription"
            maxlength="500"><?= e($categoryDescription) ?></textarea>
    </label>
    <span class="error"><?= e($errors["CategoryDescription"] ?? "") ?></span>
    <p>Status *
        <?php foreach (["active", "inactive"] as $status) { ?>
            <label class="inline"><input type="radio" name="CategoryStatus"
                value="<?= $status ?>"
                <?php if ($categoryStatus === $status) echo "checked"; ?>>
                <?= ucfirst($status) ?></label>
        <?php } ?>
    </p>
    <span class="error"><?= e($errors["CategoryStatus"] ?? "") ?></span>
    <?php if (hasUpload($categoryIcon)) { ?>
        <img class="photo" alt="Current icon"
            src="../Controller/photo.php?file=<?= e($categoryIcon) ?>">
    <?php } ?>
    <label>Icon (optional, JPG/PNG, max 2 MB)
        <input type="file" name="CategoryIcon" accept="image/jpeg,image/png">
    </label>
    <span class="error"><?= e($errors["CategoryIcon"] ?? "") ?></span>
    <button type="submit"><?= $editId ? "Update" : "Add Category" ?></button>
    <?php if ($editId) { ?><a href="../View/manage-categories.php">Cancel</a><?php } ?>
</form>

<h3 id="list">All Categories</h3>
<form class="filter" action="../View/manage-categories.php#list" method="get">
    <label class="inline">Search by category or department
        <input type="text" name="search" maxlength="100" value="<?= e($search) ?>">
    </label>
    <div>
        <button type="submit">Search</button>
        <a href="../View/manage-categories.php">Show all</a>
    </div>
</form>
<div><?php if ($result->num_rows === 0) echo "No matches."; ?></div>
<div class="scroll"><table>
    <tr><th>ID</th><th>Icon</th><th>Name</th><th>Department</th><th>Description</th>
        <th>Reports</th><th>Status</th><th>Actions</th></tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= e($row["id"]) ?></td>
            <td><?php if (hasUpload($row["icon"])) { ?>
                <img class="photo" alt=""
                    src="../Controller/photo.php?file=<?= e($row["icon"]) ?>">
            <?php } ?></td>
            <td><?= e($row["name"]) ?></td>
            <td><?= e($row["department"]) ?></td>
            <td><?= e($row["description"]) ?></td>
            <td><?= e($row["reports"]) ?></td>
            <td><span class="badge <?= e(str_replace(" ", "-", $row["status"])) ?>"><?= e(ucfirst($row["status"])) ?></span></td>
            <td class="actions">
                <a href="../View/manage-categories.php?edit=<?= e($row["id"]) ?>">Edit</a>
                <form class="inline" action="../Controller/deleteCategory.php"
                    method="post" onsubmit="return confirm('Delete this category?')">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                    <button class="danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table></div>
<?php require __DIR__ . "/footer.php"; ?>
