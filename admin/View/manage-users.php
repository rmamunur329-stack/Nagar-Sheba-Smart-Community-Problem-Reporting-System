<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Department.php";
$errors = $errors ?? [];
$roleFilter = textInput($_GET, "role");
if (!isset(getRoles()[$roleFilter])) { $roleFilter = ""; }
$editId = $editId ?? idInput($_GET, "edit");
if (!isset($userName)) {
    $user = $editId ? getUser($editId) : null;
    if ($editId && !$user) { die("User not found."); }
    $userName = $user["name"] ?? "";
    $userUsername = $user["username"] ?? "";
    $userEmail = $user["email"] ?? "";
    $userPhone = $user["phone"] ?? "";
    $userRole = $user["role"] ?? ($roleFilter ?: "citizen");
    $userDepartment = $user["department_id"] ?? 0;
    $userStatus = $user["status"] ?? "active";
    $userPhoto = $user["photo"] ?? "";
}
$search = textInput($_GET, "search");
$result = getUsers($search, $roleFilter);
$departments = getDepartments();
$currentPage = "manage-users.php";
require __DIR__ . "/header.php";
?>
<h2>Manage Users<?= $roleFilter !== "" ? ": " . e(roleName($roleFilter)) : "" ?></h2>
<h3><?= $editId ? "Edit User" : "Add User" ?></h3>
<p class="error" id="jsErrors"></p>
<p class="error"><?= e($errors["Form"] ?? "") ?></p>
<form class="card" action="../Controller/userValidation.php" method="post"
    enctype="multipart/form-data" onsubmit="return validateUserForm()" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <input type="hidden" id="UserId" name="id" value="<?= e($editId) ?>">
    <label>Name *
        <input type="text" id="UserName" name="UserName" maxlength="100"
            value="<?= e($userName) ?>">
    </label>
    <span class="error"><?= e($errors["UserName"] ?? "") ?></span>
    <label>Username *
        <input type="text" id="UserUsername" name="UserUsername" maxlength="50"
            value="<?= e($userUsername) ?>">
    </label>
    <span id="usernameMessage"></span>
    <span class="error"><?= e($errors["UserUsername"] ?? "") ?></span>
    <label>Email * (optional for citizens)
        <input type="email" id="UserEmail" name="UserEmail" maxlength="254"
            value="<?= e($userEmail) ?>">
    </label>
    <span class="error"><?= e($errors["UserEmail"] ?? "") ?></span>
    <label>Phone (optional)
        <input type="text" name="UserPhone" maxlength="20"
            value="<?= e($userPhone) ?>">
    </label>
    <span class="error"><?= e($errors["UserPhone"] ?? "") ?></span>
    <label>Password <?= $editId ? "(leave empty to keep the old one)" : "*" ?>
        <input type="password" id="UserPassword" name="UserPassword"
            maxlength="72" autocomplete="new-password">
    </label>
    <span class="error"><?= e($errors["UserPassword"] ?? "") ?></span>
    <label>Role *
        <select id="UserRole" name="UserRole">
            <?php foreach (getRoles() as $role => $roleText) { ?>
                <option value="<?= $role ?>"
                    <?php if ($userRole === $role) echo "selected"; ?>><?= e($roleText) ?></option>
            <?php } ?>
        </select>
    </label>
    <span class="error"><?= e($errors["UserRole"] ?? "") ?></span>
    <label>Department (officers and field workers)
        <select id="UserDepartment" name="UserDepartment">
            <option value="">Select a department</option>
            <?php while ($row = $departments->fetch_assoc()) { ?>
                <option value="<?= e($row["id"]) ?>"
                    <?php if ((int) $userDepartment === (int) $row["id"]) echo "selected"; ?>>
                    <?= e($row["name"]) ?></option>
            <?php } ?>
        </select>
    </label>
    <span class="error"><?= e($errors["UserDepartment"] ?? "") ?></span>
    <p>Status *
        <?php foreach (["active", "blocked"] as $status) { ?>
            <label class="inline"><input type="radio" name="UserStatus"
                value="<?= $status ?>"
                <?php if ($userStatus === $status) echo "checked"; ?>>
                <?= ucfirst($status) ?></label>
        <?php } ?>
    </p>
    <span class="error"><?= e($errors["UserStatus"] ?? "") ?></span>
    <?php if (hasUpload($userPhoto)) { ?>
        <img class="photo" alt="Current photo"
            src="../Controller/photo.php?file=<?= e($userPhoto) ?>">
    <?php } ?>
    <label>Photo (optional, JPG/PNG, max 2 MB)
        <input type="file" name="UserPhoto" accept="image/jpeg,image/png">
    </label>
    <span class="error"><?= e($errors["UserPhoto"] ?? "") ?></span>
    <button type="submit"><?= $editId ? "Update" : "Add User" ?></button>
    <?php if ($editId) { ?><a href="../View/manage-users.php">Cancel</a><?php } ?>
</form>

<h3 id="list"><?= $roleFilter !== "" ? e(roleName($roleFilter)) . " List" : "All Users" ?></h3>
<form class="filter" action="../View/manage-users.php#list" method="get">
    <label class="inline">Search
        <input type="text" id="LiveSearch" name="search" maxlength="100"
            placeholder="Name, username or email" value="<?= e($search) ?>">
    </label>
    <label class="inline">Role
        <select name="role">
            <option value="">All</option>
            <?php foreach (getRoles() as $role => $roleText) { ?>
                <option value="<?= $role ?>"
                    <?php if ($roleFilter === $role) echo "selected"; ?>><?= e($roleText) ?></option>
            <?php } ?>
        </select>
    </label>
    <div>
        <button type="submit">Search</button>
        <a href="../View/manage-users.php">Show all</a>
    </div>
</form>
<div id="liveResults" aria-live="polite"><?php if ($result->num_rows === 0) echo "No matches."; ?></div>
<div class="scroll"><table>
    <tr><th>ID</th><th>Photo</th><th>Name</th><th>Username</th><th>Email</th>
        <th>Phone</th><th>Role</th><th>Department</th><th>Status</th><th>Actions</th></tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= e($row["id"]) ?></td>
            <td><?php if (hasUpload($row["photo"])) { ?>
                <img class="photo" alt=""
                    src="../Controller/photo.php?file=<?= e($row["photo"]) ?>">
            <?php } ?></td>
            <td><?= e($row["name"]) ?></td>
            <td><?= e($row["username"]) ?></td>
            <td><?= e($row["email"]) ?></td>
            <td><?= e($row["phone"]) ?></td>
            <td><?= e(roleName($row["role"])) ?></td>
            <td><?= e($row["department"] ?? "") ?></td>
            <td><span class="badge <?= e(str_replace(" ", "-", $row["status"])) ?>"><?= e(ucfirst($row["status"])) ?></span></td>
            <td class="actions">
                <a href="../View/manage-users.php?edit=<?= e($row["id"]) ?>">Edit</a>
                <?php if ((int) $row["id"] !== (int) $_SESSION["LoggedInId"]) { ?>
                    <form class="inline" action="../Controller/deleteUser.php"
                        method="post" onsubmit="return confirm('Delete this user?')">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                        <button class="danger" type="submit">Delete</button>
                    </form>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
</table></div>
<?php require __DIR__ . "/footer.php"; ?>
