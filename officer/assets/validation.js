let submitForm = true;
let attempts = 0;
let maxAttempts = 3;

function showError(text) {
    let message = document.getElementById("message");
    message.innerHTML = text;
    message.style.color = "red";
    return false;
}

function showSuccess(text) {
    let message = document.getElementById("message");
    message.innerHTML = text;
    message.style.color = "green";
    return submitForm;
}

function wrongPassword(reason) {
    attempts++;
    let message = document.getElementById("message");

    if (attempts >= maxAttempts) {
        document.getElementById("submitBtn").disabled = true;
        message.innerHTML = reason + "<br>Too many wrong attempts! Locked for 10 seconds.";
        setTimeout(unlockForm, 10000);
    } else {
        let left = maxAttempts - attempts;
        message.innerHTML = reason + "<br>Attempts left: " + left;
    }

    message.style.color = "red";
    return false;
}

function unlockForm() {
    attempts = 0;
    document.getElementById("submitBtn").disabled = false;
    document.getElementById("message").innerHTML = "You can try again now.";
    document.getElementById("message").style.color = "green";
}

function validateRegister() {
    let fullname = document.getElementById("fullname").value.trim();
    let officerId = document.getElementById("officerid").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let dob = document.getElementById("dob").value;
    let male = document.getElementById("male").checked;
    let female = document.getElementById("female").checked;
    let department = document.getElementById("department").value;
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirm").value;
    let idcard = document.getElementById("idcard").value;
    let terms = document.getElementById("terms").checked;

    let specialChar = /[!@#$%^&*]/;
    let phonePattern = /^01[0-9]{9}$/;

    if (fullname === "") {
        return showError("Full name is required.");
    }
    if (fullname.length < 2) {
        return showError("Full name needs at least 2 characters.");
    }

    if (officerId === "") {
        return showError("Officer ID is required.");
    }

    if (email === "") {
        return showError("Official email is required.");
    }
    if (email.indexOf("@") === -1 || email.indexOf(".") === -1) {
        return showError("Enter a valid email address.");
    }

    if (phone === "") {
        return showError("Phone number is required.");
    }
    if (!phonePattern.test(phone)) {
        return showError("Phone must be 11 digits and start with 01.");
    }

    if (dob === "") {
        return showError("Please select your date of birth.");
    }

    if (!male && !female) {
        return showError("Please select your gender.");
    }

    if (department === "") {
        return showError("Please select a department.");
    }

    if (password.length < 5) {
        return wrongPassword("Password needs at least 5 characters.");
    }
    if (password === password.toLowerCase()) {
        return wrongPassword("Password needs an uppercase letter.");
    }
    if (!specialChar.test(password)) {
        return wrongPassword("Password needs at least one special character.");
    }
    if (password !== confirm) {
        return wrongPassword("Password and confirm password must match.");
    }

    if (idcard === "") {
        return showError("Please upload your office ID card.");
    }
    let file = document.getElementById("idcard").files[0];
    if (!/\.(jpe?g|png)$/i.test(file.name)) {
        return showError("ID card must be a JPG or PNG image.");
    }
    if (file.size > 2 * 1024 * 1024) {
        return showError("ID card must be at most 2 MB.");
    }

    if (!terms) {
        return showError("You must confirm the information and agree to the terms.");
    }

    attempts = 0;
    console.log("Registration validated for " + fullname);
    return showSuccess("Validation passed!");
}

function validateLogin() {
    let officerId = document.getElementById("officerid").value.trim();
    let password = document.getElementById("password").value;

    if (officerId === "") {
        return showError("Officer ID is required.");
    }
    if (password === "") {
        return showError("Password is required.");
    }
    return showSuccess("Logging in...");
}

function validateSearch() {
    let keyword = document.getElementById("keyword").value.trim();

    if (keyword !== "" && keyword.length < 2) {
        return showError("Keyword needs at least 2 characters.");
    }

    return showSuccess("Search is ready!");
}

function validateDecision() {
    let decision = document.getElementById("decision").value;
    let remarks = document.getElementById("remarks").value.trim();

    if (decision === "reject" || decision === "info") {
        if (remarks === "") {
            return showError("Remarks are required when you reject a report or ask for more information.");
        }
        if (remarks.length < 5) {
            return showError("Remarks need at least 5 characters.");
        }
    }

    return showSuccess("Ready to submit!");
}

function validateAssign() {
    let worker = document.getElementById("worker").value;
    let dueDate = document.getElementById("duedate").value;

    if (worker === "") {
        return showError("Please select a field worker.");
    }
    if (dueDate === "") {
        return showError("Please select a due date.");
    }
    let today = new Date().toISOString().slice(0, 10);
    if (dueDate < today) {
        return showError("Due date cannot be in the past.");
    }

    return showSuccess("Worker assignment is ready!");
}

function validateVerify() {
    let reject = document.getElementById("reject").checked;
    let remarks = document.getElementById("remarks").value.trim();
    let checked = document.getElementById("checked").checked;

    if (!checked) {
        return showError("Please confirm that you have checked the photos and the work.");
    }

    if (reject && remarks === "") {
        return showError("Remarks required");
    }

    return showSuccess("Ready to submit!");
}

function validateFilter() {
    let from = document.getElementById("from").value;
    let to = document.getElementById("to").value;

    if (from !== "" && to !== "" && from > to) {
        return showError("From date cannot be after the To date.");
    }

    return showSuccess("Filter is ready!");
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

function checkAvailability(inputId, messageId, field) {
    let input = document.getElementById(inputId);
    let message = document.getElementById(messageId);
    if (!input || !message) return;

    input.addEventListener("input", function () {
        message.textContent = "";
    });
    input.addEventListener("blur", function () {
        let value = input.value.trim();
        if (value === "") return;
        let url = "../Controller/check_officer.php?field=" + field +
            "&value=" + encodeURIComponent(value);
        requestJSON(url, function (data) {
            message.textContent = data.exists ? " Already registered." : " Available.";
            message.style.color = data.exists ? "red" : "green";
        }, function () {
            message.textContent = " Could not check.";
            message.style.color = "gray";
        });
    });
}
checkAvailability("officerid", "officerIdMessage", "officerid");
checkAvailability("email", "emailMessage", "email");

let keywordBox = document.getElementById("keyword");
let liveResults = document.getElementById("liveResults");
if (keywordBox && liveResults) {
    let timer;
    keywordBox.addEventListener("input", function () {
        let value = keywordBox.value.trim();
        clearTimeout(timer);
        liveResults.textContent = "";
        if (value.length < 2) return;

        timer = setTimeout(function () {
            let url = "../Controller/reports_api.php?keyword=" + encodeURIComponent(value);
            requestJSON(url, function (reports) {
                liveResults.textContent = reports.length ? "Live matches:" : "No matches.";
                for (let report of reports) {
                    let item = document.createElement("p");
                    let link = document.createElement("a");
                    link.href = "report-details.php?id=" + encodeURIComponent(report.id);
                    link.textContent = "R" + report.id + " - " + report.title +
                        " (" + report.location + ") - " + report.status_label;
                    item.appendChild(link);
                    liveResults.appendChild(item);
                }
            }, function () {
                liveResults.textContent = "Search failed.";
            });
        }, 300);
    });
}

if (document.getElementById("statCards")) {
    setInterval(function () {
        requestJSON("../Controller/reports_api.php?summary=1", function (counts) {
            document.getElementById("countTotal").textContent = counts.total;
            document.getElementById("countPending").textContent = counts.pending;
            document.getElementById("countProgress").textContent = counts.progress;
            document.getElementById("countVerify").textContent = counts.verify;
            document.getElementById("countResolved").textContent = counts.resolved;
        }, function () {});
    }, 30000);
}
