<?php
// createaccount.php
require_once 'usersdb.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Create Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <?php include_once 'createandloginstyle.php'; ?>
</head>
<body>
    <?php include_once 'cipher_animation.php'; ?>

    <div class="main-container">
        <div class="logo-section">
            <h1 class="logo">Cipher</h1>
            <p class="tagline">Join now, Achieve Financial Stability</p>
        </div>
        <form id="form1Container" action="createaccountphp.php" method="POST" class="form1-container">
            <h2 class="form-title createaccounttitle">Create Account</h2>
            <div id="createAccountFormInner">
                <div class="inputs-scrollable">
                    <div class="createaccountinputs">
                        <div class="form-group email-field">
                            <label for="email">Email</label>
                            <input type="text" id="email" name="email" required>
                        </div>
                        <div class="form-group field">
                            <label for="firstName">First Name</label>
                            <input type="text" id="firstName" name="firstName" required>
                        </div>
                        <div class="form-group field">
                            <label for="lastName">Last Name</label>
                            <input type="text" id="lastName" name="lastName" required>
                        </div>
                        <div class="form-group field">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required>
                        </div>
                        <div class="form-group password-field">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <div class="form-group password-field">
                            <label for="confirmPassword">Confirm Password</label>
                            <input type="password" id="confirmPassword" name="confirmPassword" required>
                        </div>
                    </div>
                </div>
                <div class="termsbuttonandlinkdiv">
                    <div class="form-group terms-field">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">I agree to the <a href="terms.html">Terms and Conditions</a></label>
                    </div>
                    <div class="button-field">
                        <button type="button" id="createAccountButton">Create Account</button>
                    </div>
                    <div class="link-field">
                        <div class="link">
                            <p>Already a member? <a href="login.php">Login</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div id="alertBox" class="alert"></div>

    <script>
        function init() {
            console.log('Initializing create account page...');

            const createAccountForm = document.getElementById('form1Container');
            if (createAccountForm) {
                createAccountForm.addEventListener('submit', (event) => {
                    console.log('Form submit intercepted');
                    event.preventDefault();
                    handleSubmit();
                });
            } else {
                console.error('Create Account form not found');
            }

            const createAccountButton = document.getElementById('createAccountButton');
            if (createAccountButton) {
                createAccountButton.addEventListener('click', handleSubmit);
            } else {
                console.error('Create Account button not found');
            }

            <?php
            if (isset($_SESSION['error'])) {
                echo 'showAlert("' . htmlspecialchars($_SESSION['error']) . '");';
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['message'])) {
                echo 'showAlert("' . htmlspecialchars($_SESSION['message']) . '");';
                unset($_SESSION['message']);
            }
            ?>
        }

        function showAlert(message, redirectUrl = null) {
            const alertBox = document.getElementById('alertBox');
            if (!alertBox) {
                console.error('Alert box not found');
                return;
            }
            alertBox.textContent = message;
            alertBox.classList.add('show');
            setTimeout(() => {
                alertBox.classList.remove('show');
                if (redirectUrl) {
                    window.location.href = redirectUrl;
                }
            }, 3000);
        }

        async function checkDuplicate(field, value) {
            try {
                const response = await fetch('check_duplicates.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `${field}=${encodeURIComponent(value)}`
                });
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                const data = await response.json();
                console.log(`check_duplicates.php response for ${field}:`, data);
                return data;
            } catch (error) {
                console.error('AJAX error in checkDuplicate:', error);
                showAlert('Error checking duplicates. Please try again.');
                return { exists: true, error: 'Network error' };
            }
        }

        async function checkAccountStatus(email) {
            try {
                const response = await fetch('check_duplicates.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `email=${encodeURIComponent(email)}&check_status=true`
                });
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                const data = await response.json();
                console.log('check_duplicates.php status response:', data);
                return data;
            } catch (error) {
                console.error('AJAX error in checkAccountStatus:', error);
                showAlert('Error checking account status. Please try again.');
                return { error: 'Network error' };
            }
        }

        async function handleSubmit() {
            const emailInput = document.getElementById('email');
            const firstNameInput = document.getElementById('firstName');
            const lastNameInput = document.getElementById('lastName');
            const usernameInput = document.getElementById('username');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirmPassword');
            const termsCheckbox = document.getElementById('terms');

            if (!emailInput || !firstNameInput || !lastNameInput || !usernameInput || !passwordInput || !confirmPasswordInput || !termsCheckbox) {
                console.error('One or more form inputs not found');
                showAlert('An error occurred. Please refresh the page.');
                return;
            }

            const email = emailInput.value.trim();
            const firstName = firstNameInput.value.trim();
            const lastName = lastNameInput.value.trim();
            const username = usernameInput.value.trim();
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            const terms = termsCheckbox.checked;

            passwordInput.classList.remove('password-match');
            confirmPasswordInput.classList.remove('password-match');

            const emailRegex = /^[\w\.-]+@[\w\.-]+\.\w+$/;
            const usernameRegex = /^[a-zA-Z0-9_-]{3,20}$/;

            if (!email) {
                showAlert('Please enter your email');
                return;
            }
            if (!emailRegex.test(email)) {
                showAlert('Invalid email address');
                return;
            }
            if (!firstName) {
                showAlert('Please enter your first name');
                return;
            }
            if (!lastName) {
                showAlert('Please enter your last name');
                return;
            }
            if (!username) {
                showAlert('Please create a username');
                return;
            }
            if (!usernameRegex.test(username)) {
                showAlert('Username must be 3-20 characters and contain only letters, numbers, underscores, or hyphens');
                return;
            }
            if (password.length < 8) {
                showAlert('Password must be at least 8 characters');
                return;
            }
            if (!/\d/.test(password)) {
                showAlert('Password must contain at least one number');
                return;
            }
            if (!/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
                showAlert('Password must contain at least one special character');
                return;
            }
            if (password !== confirmPassword) {
                showAlert('Passwords do not match');
                return;
            }
            if (!terms) {
                showAlert('Please review and accept our Terms and Conditions to proceed.');
                return;
            }

            const emailCheck = await checkAccountStatus(email);
            if (emailCheck.exists) {
                if (emailCheck.status === 'suspended') {
                    showAlert('This email has already been suspended', 'appeal.php');
                    return;
                } else if (emailCheck.status === 'disabled') {
                    showAlert('This user has been disabled');
                    return;
                } else if (emailCheck.status === 'active') {
                    showAlert('This email is already registered');
                    return;
                }
            }
            if (emailCheck.error) {
                showAlert('Error checking email availability');
                return;
            }

            const usernameCheck = await checkDuplicate('username', username);
            if (usernameCheck.exists) {
                showAlert('This username is already taken');
                return;
            }
            if (usernameCheck.error) {
                showAlert('Error checking username availability');
                return;
            }

            passwordInput.classList.add('password-match');
            confirmPasswordInput.classList.add('password-match');

            document.getElementById('form1Container').submit();
        }

        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>