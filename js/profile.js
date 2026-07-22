document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    var usernameError = true,
        emailError    = true,
        passwordError = true,
        passConfirm   = true;

    // Detect browser for CSS purpose
    if (navigator.userAgent.toLowerCase().indexOf('firefox') > -1) {
        document.querySelectorAll('.form form label').forEach(function(label) {
            label.classList.add('fontSwitch');
        });
    }

    // Label effect
    document.querySelectorAll('input').forEach(function(input) {
        input.addEventListener('focus', function() {
            var label = this.nextElementSibling;
            if (label && label.tagName === 'LABEL') {
                label.classList.add('active');
            }
        });

        input.addEventListener('blur', function() {
            // User Name
            if (this.classList.contains('name')) {
                var errorSpan = this.nextElementSibling;
                if (errorSpan && errorSpan.tagName === 'SPAN' && errorSpan.classList.contains('error')) {
                    if (this.value.length === 0) {
                        errorSpan.textContent = 'Please type your full name';
                        errorSpan.style.display = 'inline';
                        this.parentElement.classList.add('hasError');
                        usernameError = true;
                    } else if (this.value.length > 1 && this.value.length <= 6) {
                        errorSpan.textContent = 'Please type at least 6 characters';
                        errorSpan.style.display = 'inline';
                        this.parentElement.classList.add('hasError');
                        usernameError = true;
                    } else {
                        errorSpan.textContent = '';
                        errorSpan.style.display = 'none';
                        this.parentElement.classList.remove('hasError');
                        usernameError = false;
                    }
                }
            }
            // Email
            if (this.classList.contains('email')) {
                var errorSpan = this.nextElementSibling;
                if (errorSpan && errorSpan.tagName === 'SPAN' && errorSpan.classList.contains('error')) {
                    if (this.value.length === 0) {
                        errorSpan.textContent = 'Please type your email address';
                        errorSpan.style.display = 'inline';
                        this.parentElement.classList.add('hasError');
                        emailError = true;
                    } else {
                        errorSpan.textContent = '';
                        errorSpan.style.display = 'none';
                        this.parentElement.classList.remove('hasError');
                        emailError = false;
                    }
                }
            }

            // Password
            if (this.classList.contains('pass')) {
                var errorSpan = this.nextElementSibling;
                if (errorSpan && errorSpan.tagName === 'SPAN' && errorSpan.classList.contains('error')) {
                    if (this.value.length < 8) {
                        errorSpan.textContent = 'Please type at least 8 characters';
                        errorSpan.style.display = 'inline';
                        this.parentElement.classList.add('hasError');
                        passwordError = true;
                    } else {
                        errorSpan.textContent = '';
                        errorSpan.style.display = 'none';
                        this.parentElement.classList.remove('hasError');
                        passwordError = false;
                    }
                }
            }

            // Password confirmation
            var passConfirmField = document.querySelector('.passConfirm');
            if (passConfirmField && this.classList.contains('pass') && passConfirmField.value !== this.value) {
                var errorSpan = passConfirmField.nextElementSibling;
                if (errorSpan && errorSpan.tagName === 'SPAN' && errorSpan.classList.contains('error')) {
                    errorSpan.textContent = 'Passwords don\'t match';
                    errorSpan.style.display = 'inline';
                    passConfirmField.parentElement.classList.add('hasError');
                    passConfirm = false;
                } else {
                    errorSpan.textContent = '';
                    errorSpan.style.display = 'none';
                    passConfirmField.parentElement.classList.remove('hasError');
                    passConfirm = false;
                }
            }

            // Label effect
            var label = this.nextElementSibling;
            if (label && label.tagName === 'LABEL') {
                if (this.value.length > 0) {
                    label.classList.add('active');
                } else {
                    label.classList.remove('active');
                }
            }
        });
    });

    // Form switch
    document.querySelectorAll('a.switch').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            this.classList.toggle('active');

            var formPiece = this.closest('.form-peice');
            if (this.classList.contains('active')) {
                formPiece.classList.add('switched');
                formPiece.nextElementSibling.classList.remove('switched');
            } else {
                formPiece.classList.remove('switched');
                formPiece.nextElementSibling.classList.add('switched');
            }
        });
    });

    // Form submit
    document.querySelector('form.signup-form').addEventListener('submit', function(event) {
        event.preventDefault();

        if (usernameError || emailError || passwordError || passConfirm) {
            document.querySelectorAll('.name, .email, .pass, .passConfirm').forEach(function(input) {
                input.dispatchEvent(new Event('blur'));
            });
        } else {
            document.querySelectorAll('.signup, .login').forEach(function(el) {
                el.classList.add('switched');
            });

            setTimeout(function() {
                document.querySelectorAll('.signup, .login').forEach(function(el) {
                    el.style.display = 'none';
                });
            }, 700);

            setTimeout(function() {
                document.querySelector('.brand').classList.add('active');
            }, 300);

            setTimeout(function() {
                document.querySelector('.heading').classList.add('active');
            }, 600);

            setTimeout(function() {
                document.querySelector('.success-msg p').classList.add('active');
            }, 900);

            setTimeout(function() {
                document.querySelector('.success-msg a').classList.add('active');
            }, 1050);

            setTimeout(function() {
                document.querySelector('.form').style.display = 'none';
            }, 700);
        }
    });

    // Reload page
    document.querySelector('a.profile').addEventListener('click', function() {
        location.reload(true);
    });
});
