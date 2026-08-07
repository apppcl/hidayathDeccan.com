(function () {
    'use strict';

    var form = document.querySelector('[data-login-form]');
    var passwordInput = document.querySelector('[data-password-input]');
    var passwordToggle = document.querySelector('[data-password-toggle]');
    var submitButton = document.querySelector('[data-submit-button]');
    var submitLabel = document.querySelector('[data-submit-label]');
    var validationSummary = document.querySelector('[data-validation-summary]');

    if (passwordInput && passwordToggle) {
        passwordToggle.addEventListener('click', function () {
            var isVisible = passwordInput.type === 'text';
            passwordInput.type = isVisible ? 'password' : 'text';
            passwordToggle.setAttribute('aria-pressed', isVisible ? 'false' : 'true');
            passwordToggle.textContent = isVisible
                ? passwordToggle.dataset.showLabel
                : passwordToggle.dataset.hideLabel;
            passwordInput.focus();
        });
    }

    if (form && submitButton && submitLabel) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            if (!form.checkValidity()) {
                return;
            }

            form.dataset.submitting = 'true';
            submitButton.disabled = true;
            submitButton.setAttribute('aria-busy', 'true');
            submitLabel.textContent = submitButton.dataset.loadingLabel;
        });
    }

    if (validationSummary) {
        validationSummary.focus();
    }
}());
