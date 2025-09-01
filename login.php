<?php
// login.php
require_once 'usersdb.php';
$error = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error']) : '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <?php include_once 'createandloginstyle.php'; ?>
</head>
<body>
    <?php include_once 'cipher_animation.php'; ?>



    <div class="main-container">
        <div class="logo-section">
            <h1 class="logo">Cipher</h1>
            <p class="tagline">Journey to financial stability</p>
        </div>
        <div class="form-container" id="formContainer">
            <h2>Login</h2>
            <?php if ($error) { ?>
                <div class="alert show"><?php echo $error; ?></div>
            <?php } ?>
            <form id="loginForm" action="loginphp.php" method="POST">
                <div class="form-group identifier-field">
                    <label for="identifier">Username or Email</label>
                    <input type="text" id="identifier" name="identifier" value="<?php echo isset($_POST['identifier']) ? htmlspecialchars($_POST['identifier']) : ''; ?>" required>
                </div>
                <div class="form-group password-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="button-field">
                    <button type="button" id="loginButton">Login</button>
                </div>
                <input type="hidden" id="timezone" name="timezone">
            </form>
            <div class="link-field">
                <div class="link">
                    <p>Not a member? <a href="createaccount.php">Create Account</a></p>
                </div>
            </div>
        </div>
    </div>

    <div id="alertBox" class="alert"></div>

    <script>
        const $ = (selector) => document.querySelector(selector);

        function init() {
            console.log('Initializing login page...');
            const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone || 'Unknown';
            $('#timezone').value = timezone;
            console.log('Detected timezone:', timezone);

            const loginButton = $('#loginButton');
            if (loginButton) {
                loginButton.addEventListener('click', handleValidation);
            } else {
                console.error('Login button not found');
            }

            const loginForm = $('#loginForm');
            if (loginForm) {
                loginForm.addEventListener('submit', (event) => {
                    console.log('Form submit intercepted');
                    event.preventDefault();
                });
            }

            <?php if ($error): ?>
                showAlert('<?php echo addslashes($error); ?>');
            <?php endif; ?>

            <?php if (isset($_SESSION['message'])): ?>
                showAlert('<?php echo addslashes($_SESSION['message']); ?>');
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>
        }

        async function handleValidation(event) {
            console.log('Handling validation...');
            event.preventDefault();
            event.stopPropagation();

            const identifier = $('#identifier').value.trim();
            const password = $('#password').value.trim();
            const timezone = $('#timezone').value.trim();

            if (!identifier || !password) {
                console.log('Missing identifier or password');
                showAlert('Please enter both username/email and password');
                return;
            }

            const emailRegex = /^[\w\.-]+@[\w\.-]+\.\w+$/;
            const usernameRegex = /^[a-zA-Z0-9_-]{3,20}$/;
            const isEmail = emailRegex.test(identifier);

            try {
                const formData = new FormData();
                formData.append('identifier', identifier);
                formData.append('password', password);
                formData.append('isEmail', isEmail);
                formData.append('timezone', timezone);

                const response = await fetch('loginphp.php', {
                    method: 'POST',
                    body: formData
                });
                const text = await response.text();
                console.log('loginphp.php raw response:', text);
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                const data = JSON.parse(text);
                console.log('loginphp.php response:', data);

                if (data.success) {
                    console.log('Login successful, redirecting to dashboard...');
                    window.location.href = 'index.php';
                } else {
                    console.log('Login failed:', data.message);
                    showAlert(data.message || 'Login failed');
                }
            } catch (error) {
                console.error('Login error:', error);
                showAlert('Error during login: ' + error.message);
            }
        }

        function showAlert(message) {
            console.log('Showing alert:', message);
            const alertBox = $('#alertBox');
            alertBox.textContent = message;
            alertBox.className = 'alert';
            alertBox.classList.add('show');
            setTimeout(() => {
                alertBox.classList.remove('show');
            }, 3000);
        }

        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>