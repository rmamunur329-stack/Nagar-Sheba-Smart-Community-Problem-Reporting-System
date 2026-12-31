(function () {
    'use strict';

    var MOBILE_BREAKPOINT = 600;
    var VALID_NID_LENGTHS = [10, 13, 17];

    var form = document.querySelector('form');
    var userType = document.getElementById('userType');
    var nameInput = document.getElementById('name');
    var nidInput = document.getElementById('nid');
    var submitBtn = form.querySelector('.btn');

    form.setAttribute('novalidate', 'novalidate');

    nidInput.type = 'text';
    nidInput.setAttribute('inputmode', 'numeric');
    nidInput.setAttribute('autocomplete', 'off');
    nidInput.setAttribute('maxlength', '17');

    var fields = [userType, nameInput, nidInput];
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

    function validateUserType() {
        if (userType.value === 'User Type') {
            setError(userType, 'Please select your user type.');
            return false;
        }
        clearError(userType);
        return true;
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

    userType.addEventListener('change', function () {
        var otherPage = userType.options[userType.selectedIndex].getAttribute('data-url');
        if (otherPage) {
          window.location.href = otherPage;
          return;
        }
        validateUserType();
    });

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

    var formError = document.getElementById('error-form');

    function showServerErrors(serverErrors) {
        var map = { UserType: userType, Name: nameInput, Nid: nidInput };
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

        var okType = validateUserType();
        var okName = validateName();
        var okNid = validateNid();

        if (!(okType && okName && okNid)) {
            var firstInvalid = form.querySelector('[aria-invalid="true"]');
            if (firstInvalid) firstInvalid.focus();
            return;
        }

        formError.style.display = 'none';
        submitBtn.disabled = true;
        submitBtn.value = 'Logging in...';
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
                submitBtn.value = 'Login';
                submitBtn.style.opacity = '';
                submitBtn.style.cursor = '';
            });
        }, 600);
    });

    function adjustLayout() {
        var small = window.innerWidth <= MOBILE_BREAKPOINT;
        fields.forEach(function (field) {
            var err = errors[field.id];
            err.style.textAlign = small ? 'left' : 'center';
        });
        submitBtn.style.width = small ? '100%' : '';
    }

    window.addEventListener('resize', adjustLayout);
    window.addEventListener('orientationchange', adjustLayout);

    adjustLayout();
})();
