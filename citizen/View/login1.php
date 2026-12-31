<?php
if (!isset($errors, $csrfToken, $remember)) {
    header("Location: ../Controller/login1.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <link rel="stylesheet" href="../assets/login1.css">
    <script src="../assets/ajax.js" defer></script>
  <script src="../assets/login1.js" defer></script>
</head>
<body>

    <header>
        <h1>Nagar Sheba</h1>
    </header>

    <div>
        <h2 align="center">Login to Continue</h2>
    </div>

    <p align="center" class="success"><?php echo htmlspecialchars($loginMessage, ENT_QUOTES, "UTF-8"); ?></p>

    <form action="login1.php" method="post" align="center" novalidate>
  <input type="hidden" name="Csrf" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8"); ?>">
  <div class="field-error" id="error-form" role="alert"
    <?php if (isset($errors["Form"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["Form"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>

        <div>
            <label for="userType">User:</label>
            <select name="UserType" id="userType"
                <?php if (isset($errors["UserType"])) echo 'aria-invalid="true"'; ?>>
                <option value="User Type">User Type</option>
                <option value="Citizen" <?php if ($userType === "Citizen") echo "selected"; ?>>Citizen</option>
                <option value="Officer" data-url="<?php echo Login::$otherLogins["Officer"]; ?>" <?php if ($userType === "Officer") echo "selected"; ?>>Officer</option>
                <option value="Field Worker" data-url="<?php echo Login::$otherLogins["Field Worker"]; ?>" <?php if ($userType === "Field Worker") echo "selected"; ?>>Field Worker</option>
                <option value="Administrator" data-url="<?php echo Login::$otherLogins["Administrator"]; ?>" <?php if ($userType === "Administrator") echo "selected"; ?>>Administrator</option>
            </select>
            <div class="field-error" id="error-userType" role="alert"
                <?php if (isset($errors["UserType"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["UserType"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
        </div>
        <br>

        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="Name"
                value="<?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>"
                <?php if (isset($errors["Name"])) echo 'aria-invalid="true"'; ?>>
            <div class="field-error" id="error-name" role="alert"
                <?php if (isset($errors["Name"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["Name"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
        </div>
        <br>

        <div>
            <label for="nid">NID No.:</label>
            <input type="number" id="nid" name="Nid"
                value="<?php echo htmlspecialchars($nid, ENT_QUOTES, "UTF-8"); ?>"
                <?php if (isset($errors["Nid"])) echo 'aria-invalid="true"'; ?>>
            <div class="field-error" id="error-nid" role="alert"
                <?php if (isset($errors["Nid"])) echo 'style="display:block"'; ?>><?php echo htmlspecialchars($errors["Nid"] ?? "", ENT_QUOTES, "UTF-8"); ?></div>
        </div>
        <br>

        <div>
            <input type="checkbox" id="remember" name="Remember" value="1"
                <?php if ($remember) echo "checked"; ?>>
            <label for="remember" class="remember">Remember me</label>
        </div>
        <br>

        <div>
            <input type="submit" value="Login" class="btn">
        </div>

    </form>

    <p align="center">
        <a href="registration1.php">Register</a> |
        <a href="../../index.php">Home</a>
    </p>

</body>
</html>
