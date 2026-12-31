(function () {
  'use strict';

  var MOBILE_BREAKPOINT = 600;
  var VALID_NID_LENGTHS = [10, 13, 17];

  var form = document.querySelector('form');
  var nameInput = document.getElementById('name');
  var nidInput = document.getElementById('nid');
  var division = document.getElementById('division');
  var district = document.getElementById('District');
  var upazila = document.getElementById('UT');
  var userType = document.getElementById('userType');
  var submitBtn = form.querySelector('.btn');

  form.setAttribute('novalidate', 'novalidate');

  nidInput.type = 'text';
  nidInput.setAttribute('inputmode', 'numeric');
  nidInput.setAttribute('autocomplete', 'off');
  nidInput.setAttribute('maxlength', '17');

  function resetSelect(select, placeholder, items, enable) {
    select.innerHTML = '';
    var first = document.createElement('option');
    first.value = '';
    first.textContent = placeholder;
    select.appendChild(first);

    (items || []).forEach(function (text) {
      var opt = document.createElement('option');
      opt.value = text;
      opt.textContent = text;
      select.appendChild(opt);
    });

    select.disabled = !enable;
    select.style.backgroundColor = enable ? '' : '#f1f3f7';
    select.style.cursor = enable ? '' : 'not-allowed';
  }

  function loadDistricts(divisionName, selected) {
    resetSelect(upazila, '-- Select Upazila/Thana --', [], false);
    if (!divisionName) {
      resetSelect(district, '-- Select District --', [], false);
      return Promise.resolve();
    }
    resetSelect(district, 'Loading...', [], false);

    return getJson('location.php?division=' + encodeURIComponent(divisionName))
      .then(function (data) {
        if (division.value !== divisionName) return;
        var items = data.districts || [];
        resetSelect(district, '-- Select District --', items, items.length > 0);
        if (selected) district.value = selected;
      })
      .catch(function () {
        resetSelect(district, 'Could not load districts', [], false);
      });
  }

  function loadUpazilas(districtName, selected) {
    if (!districtName) {
      resetSelect(upazila, '-- Select Upazila/Thana --', [], false);
      return Promise.resolve();
    }
    resetSelect(upazila, 'Loading...', [], false);

    return getJson('location.php?district=' + encodeURIComponent(districtName))
      .then(function (data) {
        if (district.value !== districtName) return;
        var items = data.upazilas || [];
        resetSelect(upazila, '-- Select Upazila/Thana --', items, items.length > 0);
        if (selected) upazila.value = selected;
      })
      .catch(function () {
        resetSelect(upazila, 'Could not load upazilas', [], false);
      });
  }

  resetSelect(district, '-- Select District --', [], false);
  resetSelect(upazila, '-- Select Upazila/Thana --', [], false);

  if (division.value) {
    loadDistricts(division.value, district.getAttribute('data-selected') || '').then(function () {
      if (district.value) {
        return loadUpazilas(district.value, upazila.getAttribute('data-selected') || '');
      }
    });
  }

  division.addEventListener('change', function () {
    loadDistricts(division.value);
    validateSelect(division, 'Please select your division.');
  });

  district.addEventListener('change', function () {
    loadUpazilas(district.value);
    validateSelect(district, 'Please select your district.');
  });

  var fields = [nameInput, nidInput, division, district, upazila, userType];
  var errors = {};

  fields.forEach(function (field) {
    errors[field.id] = document.getElementById('error-' + field.id);
  });

  function setError(field, message) {
    errors[field.id].textContent = message;
    errors[field.id].style.display = 'block';
    field.style.borderColor = '#b3261e';
    field.setAttribute('aria-invalid', 'true');
  }

  function clearError(field) {
    errors[field.id].style.display = 'none';
    field.style.borderColor = '';
    field.removeAttribute('aria-invalid');
  }

  function validateName() {
    var value = nameInput.value.trim();
    if (value.length < 2) {
      setError(nameInput, 'Please enter your full name.');
      return false;
    }
    if (!/^[A-Za-z\u0980-\u09FF .'-]+$/.test(value)) {
      setError(nameInput, 'Name can only contain letters and spaces.');
      return false;
    }
    clearError(nameInput);
    return true;
  }

  function validateNid() {
    var value = nidInput.value.trim();
    if (value === '') {
      setError(nidInput, 'Please enter your NID number.');
      return false;
    }
    if (VALID_NID_LENGTHS.indexOf(value.length) === -1) {
      setError(nidInput, 'NID must be ' + VALID_NID_LENGTHS.join(', ') + ' digits.');
      return false;
    }
    clearError(nidInput);
    return true;
  }

  function validateSelect(select, message) {
    if (!select.value || select.value === 'Select User') {
      setError(select, message);
      return false;
    }
    clearError(select);
    return true;
  }

  nameInput.addEventListener('blur', validateName);
  nameInput.addEventListener('input', function () {
    if (errors.name.style.display === 'block') validateName();
  });

  nidInput.addEventListener('input', function () {
    nidInput.value = nidInput.value.replace(/\D/g, '');
    if (errors.nid.style.display === 'block') validateNid();
  });
  nidInput.addEventListener('blur', function () {
    if (nidInput.value !== '') validateNid();
  });

  upazila.addEventListener('change', function () {
    validateSelect(upazila, 'Please select your upazila/thana.');
  });
  userType.addEventListener('change', function () {
    var otherPage = userType.options[userType.selectedIndex].getAttribute('data-url');
    if (otherPage) {
      window.location.href = otherPage;
      return;
    }
    validateSelect(userType, 'Please select your user type.');
  });

  var formError = document.getElementById('error-form');

  function showServerErrors(serverErrors) {
    var map = {
      Name: nameInput, Nid: nidInput, Division: division,
      District: district, Upazila: upazila, UserType: userType
    };
    fields.forEach(function (field) { clearError(field); });

    Object.keys(map).forEach(function (key) {
      if (serverErrors[key]) setError(map[key], serverErrors[key]);
    });

    if (serverErrors.Form) {
      formError.textContent = serverErrors.Form;
      formError.style.display = 'block';
    }

    var firstInvalid = form.querySelector('[aria-invalid="true"]');
    if (firstInvalid) firstInvalid.focus();
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    var results = [
      validateName(),
      validateNid(),
      validateSelect(division, 'Please select your division.'),
      validateSelect(district, 'Please select your district.'),
      validateSelect(upazila, 'Please select your upazila/thana.'),
      validateSelect(userType, 'Please select your user type.')
    ];

    if (results.indexOf(false) !== -1) {
      var firstInvalid = form.querySelector('[aria-invalid="true"]');
      if (firstInvalid) firstInvalid.focus();
      return;
    }

    formError.style.display = 'none';
    submitBtn.disabled = true;
    submitBtn.value = 'Registering...';
    submitBtn.style.opacity = '0.7';
    submitBtn.style.cursor = 'not-allowed';

    setTimeout(function () {
      sendForm(form).then(function (data) {
        if (data.success) {
          window.location.href = data.redirect;
          return;
        }
        showServerErrors(data.errors || {});
        submitBtn.disabled = false;
        submitBtn.value = 'Register';
        submitBtn.style.opacity = '';
        submitBtn.style.cursor = '';
      });
    }, 600);
  });

  function adjustLayout() {
    var small = window.innerWidth <= MOBILE_BREAKPOINT;
    fields.forEach(function (field) {
      errors[field.id].style.textAlign = small ? 'left' : 'center';
    });
    submitBtn.style.width = small ? '100%' : '';
  }

  window.addEventListener('resize', adjustLayout);
  window.addEventListener('orientationchange', adjustLayout);

  adjustLayout();
})();
