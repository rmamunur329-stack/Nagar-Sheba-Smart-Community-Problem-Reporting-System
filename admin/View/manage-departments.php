<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Department.php";
$errors = $errors ?? [];
$editId = $editId ?? idInput($_GET, "edit");
if (!isset($departmentName)) {
    $department = $editId ? getDepartment($editId) : null;
    if ($editId && !$department) { die("Department not found."); }
    $departmentName = $department["name"] ?? "";
    $departmentEmail = $department["email"] ?? "";
    $departmentPhone = $department["phone"] ?? "";
    $departmentDescription = $department["description"] ?? "";
    $departmentStatus = $department["status"] ?? "active";
}
$search = textInput($_GET, "search");
$result = getDepartments($search);
$currentPage = "manage-departments.php";
require __DIR__ . "/header.php";
?>
<h2>Manage Departments</h2>
<h3><?= $editId ? "Edit Department" : "Add Department" ?></h3>
<p class="error" id="jsErrors"></p>
<p class="error"><?= e($errors["Form"] ?? "") ?></p>
<form class="card" action="../Controller/departmentValidation.php" method="post"
    onsubmit="return validateDepartmentForm()" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="id" value="<?= e($editId) ?>">
    <label>Name *
        <input type="text" id="DepartmentName" name="DepartmentName"
            maxlength="100" value="<?= e($departmentName) ?>">
    </label>
    <span class="error"><?= e($errors["DepartmentName"] ?? "") ?></span>
    <label>Email *
        <input type="email" id="DepartmentEmail" name="DepartmentEmail"
            maxlength="254" value="<?= e($departmentEmail) ?>">
    </label>
    <span class="error"><?= e($errors["DepartmentEmail"] ?? "") ?></span>
    <label>Phone (optional)
        <input type="text" name="DepartmentPhone" maxlength="20"
            value="<?= e($departmentPhone) ?>">
    </label>
    <span class="error"><?= e($errors["DepartmentPhone"] ?? "") ?></span>
    <label>Description (optional)
        <textarea name="DepartmentDescription"
            maxlength="500"><?= e($departmentDescription) ?></textarea>
    </label>
    <span class="error"><?= e($errors["DepartmentDescription"] ?? "") ?></span>
    <p>Status *
        <?php foreach (["active", "inactive"] as $status) { ?>
            <label class="inline"><input type="radio" name="DepartmentStatus"
                value="<?= $status ?>"
                <?php if ($departmentStatus === $status) echo "checked"; ?>>
                <?= ucfirst($status) ?></label>
        <?php } ?>
    </p>
    <span class="error"><?= e($errors["DepartmentStatus"] ?? "") ?></span>
    <button type="submit"><?= $editId ? "Update" : "Add Department" ?></button>
    <?php if ($editId) { ?><a href="../View/manage-departments.php">Cancel</a><?php } ?>
</form>

<h3 id="list">All Departments</h3>
<form class="filter" action="../View/manage-departments.php#list" method="get">
    <label class="inline">Search by name
        <input type="text" name="search" maxlength="100" value="<?= e($search) ?>">
    </label>
    <div>
        <button type="submit">Search</button>
        <a href="../View/manage-departments.php">Show all</a>
    </div>
</form>
<div><?php if ($result->num_rows === 0) echo "No matches."; ?></div>
<div class="scroll"><table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Description</th>
        <th>Categories</th><th>Staff</th><th>Status</th><th>Actions</th></tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= e($row["id"]) ?></td>
            <td><?= e($row["name"]) ?></td>
            <td><?= e($row["email"]) ?></td>
            <td><?= e($row["phone"]) ?></td>
            <td><?= e($row["description"]) ?></td>
            <td><?= e($row["categories"]) ?></td>
            <td><?= e($row["staff"]) ?></td>
            <td><span class="badge <?= e(str_replace(" ", "-", $row["status"])) ?>"><?= e(ucfirst($row["status"])) ?></span></td>
            <td class="actions">
                <a href="../View/manage-departments.php?edit=<?= e($row["id"]) ?>">Edit</a>
                <form class="inline" action="../Controller/deleteDepartment.php"
                    method="post" onsubmit="return confirm('Delete this department?')">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                    <button class="danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table></div>
<?php require __DIR__ . "/footer.php"; ?>
