let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

function fieldValue(id) {
    return document.getElementById(id).value.trim();
}

function showErrors(errors) {
    let box = document.getElementById("jsErrors");
    box.textContent = errors.join(" ");
    if (errors.length > 0) box.scrollIntoView({ block: "center" });
    return errors.length === 0;
}

function validateUserForm() {
    let password = document.getElementById("UserPassword").value;
    let isEdit = fieldValue("UserId") !== "0";
    let errors = [];
    if (fieldValue("UserName") === "") errors.push("Name is required.");
    if (!/^[A-Za-z0-9_]{3,50}$/.test(fieldValue("UserUsername"))) {
        errors.push("Invalid username.");
    }
    if (!(fieldValue("UserRole") === "citizen" && fieldValue("UserEmail") === "") &&
        !emailPattern.test(fieldValue("UserEmail"))) {
        errors.push("Invalid email.");
    }
    if (!(isEdit && password === "") && password.length < 6) {
        errors.push("Use at least 6 password characters.");
    }
    if (["officer", "worker"].includes(fieldValue("UserRole")) &&
        fieldValue("UserDepartment") === "") {
        errors.push("Select a department for this role.");
    }
    return showErrors(errors);
}

function validateRegisterForm() {
    let errors = [];
    if (fieldValue("UserName") === "") errors.push("Name is required.");
    if (!/^[A-Za-z0-9_]{3,50}$/.test(fieldValue("UserUsername"))) {
        errors.push("Invalid username.");
    }
    if (!emailPattern.test(fieldValue("UserEmail"))) errors.push("Invalid email.");
    if (document.getElementById("UserPassword").value.length < 6) {
        errors.push("Use at least 6 password characters.");
    }
    return showErrors(errors);
}

function validateDepartmentForm() {
    let errors = [];
    if (fieldValue("DepartmentName") === "") errors.push("Name is required.");
    if (!emailPattern.test(fieldValue("DepartmentEmail"))) errors.push("Invalid email.");
    return showErrors(errors);
}

function validateCategoryForm() {
    let errors = [];
    if (fieldValue("CategoryName") === "") errors.push("Name is required.");
    if (fieldValue("CategoryDepartment") === "") errors.push("Select a department.");
    return showErrors(errors);
}

function validateSettingsForm() {
    let errors = [];
    if (fieldValue("SiteName") === "") errors.push("Site name is required.");
    if (!emailPattern.test(fieldValue("ContactEmail"))) errors.push("Invalid email.");
    return showErrors(errors);
}

function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        if (xhr.status !== 200) { onError(); return; }
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (error) { onError(); return; }
        onSuccess(data);
    };
    xhr.onerror = onError;
    xhr.send();
}

let usernameBox = document.getElementById("UserUsername");
if (usernameBox) {
    let message = document.getElementById("usernameMessage");
    let requestNumber = 0;
    usernameBox.addEventListener("input", function () {
        requestNumber++;
        message.textContent = "";
    });
    usernameBox.addEventListener("blur", function () {
        let value = usernameBox.value.trim();
        let current = ++requestNumber;
        if (value === "") return;
        let idBox = document.getElementById("UserId");
        let url = "../Controller/check_username.php?id=" + (idBox ? idBox.value : 0) +
            "&value=" + encodeURIComponent(value);
        requestJSON(url, function (data) {
            if (current !== requestNumber) return;
            message.textContent = data.exists ? "Already exists." : "Available.";
        }, function () {
            if (current === requestNumber) message.textContent = "Could not check.";
        });
    });
}

let searchBox = document.getElementById("LiveSearch");
if (searchBox) {
    let results = document.getElementById("liveResults");
    let timer;
    let requestNumber = 0;
    searchBox.addEventListener("input", function () {
        let value = searchBox.value.trim();
        let current = ++requestNumber;
        clearTimeout(timer);
        results.textContent = "";
        if (value === "") return;
        timer = setTimeout(function () {
            requestJSON("../Controller/search.php?search=" + encodeURIComponent(value),
                function (users) {
                    if (current !== requestNumber) return;
                    results.textContent = users.length ? "Live matches:" : "No matches.";
                    for (let user of users) {
                        let item = document.createElement("p");
                        let link = document.createElement("a");
                        link.href = "../View/manage-users.php?edit=" + encodeURIComponent(user.id);
                        link.textContent = user.name + " (" + user.username + ")";
                        item.appendChild(link);
                        results.appendChild(item);
                    }
                }, function () {
                    if (current === requestNumber) results.textContent = "Search failed.";
                });
        }, 250);
    });
}

let usersMenu = document.getElementById("UsersMenu");
if (usersMenu) {
    document.addEventListener("click", function (event) {
        if (!usersMenu.contains(event.target)) usersMenu.open = false;
    });
}

let showPassword = document.getElementById("ShowPassword");
if (showPassword) {
    showPassword.addEventListener("change", function () {
        document.getElementById("LoginPassword").type =
            showPassword.checked ? "text" : "password";
    });
}
