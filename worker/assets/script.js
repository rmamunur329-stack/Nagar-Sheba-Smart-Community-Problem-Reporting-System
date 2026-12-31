function requestJSON(url, onSuccess, onError) {
  let xhr = new XMLHttpRequest();
  xhr.open("GET", url, true);
  xhr.onload = function () {
    if (xhr.status != 200) {
      onError();
      return;
    }
    onSuccess(JSON.parse(xhr.responseText));
  };
  xhr.onerror = onError;
  xhr.send();
}

function cleanText(text) {
  return text.replace(/&/g, "&amp;").replace(/</g, "&lt;");
}

function showStatus(status) {
  return '<span class="status ' + status.replace(" ", "") + '">' + status + '</span>';
}

function showPriority(priority) {
  return '<span class="' + priority + '">' + priority + '</span>';
}

function clearErrors() {
  let errors = document.querySelectorAll(".error");
  for (let i = 0; i < errors.length; i++) {
    errors[i].textContent = "";
  }
}

let searchNumber = 0;

function searchTasks() {
  let search = document.getElementById("search").value.trim();
  let priority = document.getElementById("priority").value;
  let url = "../../Controller/field_worker/searchTasks.php?search=" +
    encodeURIComponent(search) + "&priority=" + encodeURIComponent(priority);

  searchNumber++;
  let current = searchNumber;

  requestJSON(url, function (tasks) {
    if (current == searchNumber) {
      showTasks(tasks);
    }
  }, function () {
    if (current == searchNumber) {
      document.getElementById("taskList").innerHTML =
        '<tr><td colspan="7">Could not load tasks. Please reload the page.</td></tr>';
    }
  });
}

function showTasks(tasks) {
  let rows = "";
  for (let i = 0; i < tasks.length; i++) {
    let t = tasks[i];
    rows += "<tr>";
    rows += "<td>T" + t.id + "</td>";
    rows += "<td>" + cleanText(t.title) + "</td>";
    rows += "<td>" + cleanText(t.location) + "</td>";
    rows += "<td>" + showPriority(t.priority) + "</td>";
    rows += "<td>" + t.deadline + "</td>";
    rows += "<td>" + showStatus(t.status) + "</td>";
    rows += '<td><a href="task-details.php?id=' + t.id + '">View</a> | ';
    rows += '<a href="update-task.php?id=' + t.id + '">Update</a></td>';
    rows += "</tr>";
  }
  if (rows == "") {
    rows = '<tr><td colspan="7">No task found.</td></tr>';
  }
  document.getElementById("taskList").innerHTML = rows;
}

function showResolvedFields() {
  let show = "none";
  if (document.getElementById("newStatus").value == "Resolved") {
    show = "table-row";
  }
  document.getElementById("photoRow").style.display = show;
  document.getElementById("confirmRow").style.display = show;
}

if (document.getElementById("updateForm")) {
  showResolvedFields();
}

function loadCurrentStatus() {
  let id = document.getElementById("task").value;
  let box = document.getElementById("currentStatus");
  box.textContent = "-";
  if (id == "") {
    return;
  }
  requestJSON("../../Controller/field_worker/taskStatus.php?id=" + id, function (task) {
    if (document.getElementById("task").value == id) {
      box.innerHTML = showStatus(task.status);
    }
  }, function () {
    box.textContent = "Could not load status";
  });
}

function validateUpdate() {
  let status = document.getElementById("newStatus").value;
  let note = document.getElementById("note").value.trim();
  let photo = document.getElementById("photo");
  let valid = true;

  clearErrors();

  if (document.getElementById("task").value == "") {
    document.getElementById("taskError").textContent = "Please select a task";
    valid = false;
  }

  if (status == "") {
    document.getElementById("statusError").textContent = "Please select a status";
    valid = false;
  }

  if (document.getElementById("workDate").value == "") {
    document.getElementById("dateError").textContent = "Please enter the work date";
    valid = false;
  }

  if (note.length < 10) {
    document.getElementById("noteError").textContent = "Please write at least 10 characters about the work";
    valid = false;
  }

  if (status == "Resolved") {
    if (photo.files.length == 0) {
      document.getElementById("photoError").textContent = "Please add a photo of the finished work";
      valid = false;
    } else if (photo.files[0].size > 2 * 1024 * 1024) {
      document.getElementById("photoError").textContent = "Maximum size is 2 MB";
      valid = false;
    }

    if (!document.getElementById("confirmWork").checked) {
      document.getElementById("confirmError").textContent = "Please confirm that the work is finished";
      valid = false;
    }
  }

  return valid;
}

function checkExists(field) {
  let value = document.getElementById(field).value.trim();
  let error = document.getElementById(field + "Error");
  error.textContent = "";
  if (value == "") {
    return;
  }
  let url = "../../Controller/auth/checkWorker.php?field=" + field +
    "&value=" + encodeURIComponent(value);
  requestJSON(url, function (data) {
    if (data.exists && document.getElementById(field).value.trim() == value) {
      error.textContent = "Already exists.";
    }
  }, function () {
    error.textContent = "Could not check.";
  });
}

function validateRegister() {
  let password = document.getElementById("password").value;
  let valid = true;

  clearErrors();

  if (document.getElementById("name").value.trim() == "") {
    document.getElementById("nameError").textContent = "Name is required.";
    valid = false;
  }
  if (!/^FW-[0-9]{3,6}$/i.test(document.getElementById("workerid").value.trim())) {
    document.getElementById("workeridError").textContent = "Enter a valid worker ID, like FW-210.";
    valid = false;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(document.getElementById("email").value.trim())) {
    document.getElementById("emailError").textContent = "Enter a valid email address.";
    valid = false;
  }
  if (!/^01[3-9][0-9]{8}$/.test(document.getElementById("phone").value.trim())) {
    document.getElementById("phoneError").textContent = "Enter a valid 11 digit phone number.";
    valid = false;
  }
  if (!document.querySelector('input[name="gender"]:checked')) {
    document.getElementById("genderError").textContent = "Select a gender.";
    valid = false;
  }
  if (document.getElementById("department").value == "") {
    document.getElementById("departmentError").textContent = "Select a department.";
    valid = false;
  }
  if (password.length < 6) {
    document.getElementById("passwordError").textContent = "Use at least 6 characters.";
    valid = false;
  } else if (password != document.getElementById("confirmPassword").value) {
    document.getElementById("confirmPasswordError").textContent = "Passwords do not match.";
    valid = false;
  }
  return valid;
}
