<?php
// signupbroker.php
ob_start();
error_log("[signupbroker.php] Script started for URL: " . $_SERVER['REQUEST_URI']);
require_once 'session.php';

// Log initial state
error_log("[signupbroker.php] Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset') . 
          ", user_rank: " . ($_SESSION['user_rank'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("[signupbroker.php] Checking session timeout");
    checkSessionTimeout();
    error_log("[signupbroker.php] Verifying user session");
    if (!verifyUserSession()) {
        error_log("[signupbroker.php] Session verification failed");
        $_SESSION['error'] = $_SESSION['error'] ?? 'Invalid session. Please log in again.';
        header('Location: errorlog.php');
        ob_end_clean();
        exit;
    }
} catch (Exception $e) {
    error_log("[signupbroker.php] Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    header('Location: errorlog.php');
    ob_end_clean();
    exit;
}

// Get user_id, username, and programme-related session variables
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
$user_rank = $_SESSION['user_rank'] ?? 'regular';
error_log("[signupbroker.php] Session variables - user_id: $user_id, username: $username, subaccount_id: " . ($subaccount_id ?? 'null') . ", user_rank: $user_rank");

// Connect to database to fetch user details
try {
    error_log("[signupbroker.php] Attempting database connection");
    $pdo = connectToDatabase();
    error_log("[signupbroker.php] Database connection successful");

    // Verify user exists
    $stmt = $pdo->prepare("SELECT id, username, email, account_status FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log("[signupbroker.php] User not found for user_id: $user_id");
        $_SESSION['error'] = 'User not found';
        header('Location: errorlog.php');
        ob_end_clean();
        exit;
    }

    // Verify username and email match session
    if (trim($user['username']) !== trim($username) || trim($user['email']) !== trim($_SESSION['email'])) {
        error_log("[signupbroker.php] Session mismatch - db_username: {$user['username']}, session_username: $username, db_email: {$user['email']}, session_email: {$_SESSION['email']}");
        $_SESSION['error'] = 'Invalid session data';
        header('Location: errorlog.php');
        ob_end_clean();
        exit;
    }

    // Check account status
    if ($user['account_status'] === 'suspended') {
        error_log("[signupbroker.php] Account suspended for user_id: $user_id");
        $_SESSION['error'] = 'Your account is suspended.';
        header('Location: appeal.php');
        ob_end_clean();
        exit;
    } elseif ($user['account_status'] === 'disabled') {
        error_log("[signupbroker.php] Account disabled for user_id: $user_id");
        $_SESSION['error'] = 'Your account is disabled.';
        header('Location: login.php');
        ob_end_clean();
        exit;
    }

    // Verify subaccount_id if set
    if ($subaccount_id) {
        error_log("[signupbroker.php] Verifying subaccount_id: $subaccount_id for user_id: $user_id");
        $stmt = $pdo->prepare("SELECT subaccount_id FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$subaccount_id, $user_id]);
        if ($stmt->rowCount() === 0) {
            error_log("[signupbroker.php] Invalid subaccount_id: $subaccount_id for user_id: $user_id");
            $_SESSION['error'] = 'Invalid sub-account session';
            header('Location: errorlog.php');
            ob_end_clean();
            exit;
        }
        error_log("[signupbroker.php] Subaccount verification successful for subaccount_id: $subaccount_id");
    } else {
        error_log("[signupbroker.php] No subaccount_id set in session");
    }

} catch (PDOException $e) {
    error_log("[signupbroker.php] Database error: " . $e->getMessage());
    $_SESSION['error'] = 'Database connection error: ' . $e->getMessage();
    header('Location: errorlog.php');
    ob_end_clean();
    exit;
}

// Get and validate programme from URL
$programme = isset($_GET['programme']) ? trim(urldecode($_GET['programme'])) : '';
$programme_lower = strtolower($programme);
$valid_programmes = array_map('strtolower', ['Bouncestream', 'Momentum', 'Baseflow', 'Marketwave', 'Counterforce', 'Outstream']);
$valid_programmes_display = ['Bouncestream', 'Momentum', 'Baseflow', 'Marketwave', 'Counterforce', 'Outstream'];
if (!in_array($programme_lower, $valid_programmes)) {
    error_log("[signupbroker.php] Invalid or missing programme parameter: " . ($_GET['programme'] ?? 'Not set'));
    $_SESSION['error'] = 'Invalid programme selected.';
    header('Location: errorlog.php');
    ob_end_clean();
    exit;
}
$programme = $valid_programmes_display[array_search($programme_lower, $valid_programmes)];
error_log("[signupbroker.php] Processing programme: $programme for user_id: $user_id" . ($subaccount_id ? ", subaccount_id: $subaccount_id" : ""));

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_credentials') {
    try {
        // Validate inputs first
        $broker = trim($_POST['broker'] ?? '');
        $server = trim($_POST['server'] ?? '');
        $login = trim($_POST['login'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $submitted_programme = trim($_POST['programme'] ?? '');
        $submitted_programme_lower = strtolower($submitted_programme);
        $subaccount_id = isset($_POST['subaccount_id']) && $_POST['subaccount_id'] !== '' && is_numeric($_POST['subaccount_id']) ? (int)$_POST['subaccount_id'] : null;
        $broker_account_type = trim($_POST['broker_account_type'] ?? '');
        
        error_log("[signupbroker.php] Received subaccount_id: " . ($subaccount_id ?? 'null') . ", broker_account_type: $broker_account_type");

        if (empty($broker) || empty($server) || empty($login) || empty($password)) {
            throw new Exception('All fields (broker, server, login, password) are required.');
        }
        if ($submitted_programme_lower !== $programme_lower) {
            error_log("[signupbroker.php] Programme mismatch: Submitted '$submitted_programme' (lowercase: '$submitted_programme_lower') vs URL '$programme' (lowercase: '$programme_lower')");
            throw new Exception('Submitted programme does not match the requested programme.');
        }
        $valid_brokers = ['exness', 'assexmarkets', 'deriv', 'fundednext'];
        if (!in_array(strtolower($broker), $valid_brokers)) {
            error_log("[signupbroker.php] Invalid broker selected: $broker");
            throw new Exception('Invalid broker selected.');
        }
        if ($user_rank !== 'unique' && in_array(strtolower($broker), ['deriv', 'fundednext'])) {
            error_log("[signupbroker.php] User rank '$user_rank' attempted to submit restricted broker: $broker");
            throw new Exception('Selected broker is only available for unique users.');
        }

        // Validate subaccount_id
        if ($subaccount_id !== null) {
            if ($subaccount_id < 1 || $subaccount_id > 20) {
                error_log("[signupbroker.php] Invalid subaccount_id value: $subaccount_id (must be between 1 and 20)");
                throw new Exception('Invalid sub-account ID.');
            }
        }

        // Validate broker_account_type
        if (!in_array($broker_account_type, ['main_account', 'subaccount', ''])) {
            error_log("[signupbroker.php] Invalid broker_account_type: $broker_account_type");
            throw new Exception('Invalid broker account type.');
        }

        // Fetch broker_account_username and set broker_account_type
        $broker_account_username = $user['username'];
        if ($subaccount_id !== null) {
            $stmt = $pdo->prepare("SELECT username FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
            $stmt->execute([$subaccount_id, $user_id]);
            $subaccount = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$subaccount) {
                error_log("[signupbroker.php] Subaccount ID $subaccount_id not found for user_id: $user_id");
                throw new Exception('Invalid sub-account ID. Please ensure the sub-account exists.');
            }
            $broker_account_username = $subaccount['username'];
            if ($broker_account_type !== 'subaccount') {
                error_log("[signupbroker.php] Broker account type mismatch: Expected 'subaccount' for subaccount_id: $subaccount_id, got: $broker_account_type");
                throw new Exception('Broker account type mismatch for subaccount.');
            }
        } else {
            if ($broker_account_type !== 'main_account' && $broker_account_type !== '') {
                error_log("[signupbroker.php] Broker account type mismatch: Expected 'main_account' or empty for main account, got: $broker_account_type");
                throw new Exception('Broker account type mismatch for main account.');
            }
            $broker_account_type = 'main_account';
        }
        error_log("[signupbroker.php] Account details - broker_account_username: $broker_account_username, broker_account_type: $broker_account_type");

        // Check for existing row and ensure no duplicates
        $query = "
            SELECT id, status 
            FROM user_programmes 
            WHERE user_id = ? AND LOWER(programme) = ? 
            AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
        $stmt = $pdo->prepare($query);
        $params = [$user_id, $programme_lower];
        if ($subaccount_id !== null) {
            $params[] = $subaccount_id;
        }
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($rows) > 1) {
            error_log("[signupbroker.php] Multiple rows found for user_id: $user_id, programme: $programme_lower" . ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : ""));
            throw new Exception('Multiple programme entries found. Please contact support.');
        } elseif (count($rows) === 0) {
            error_log("[signupbroker.php] No existing programme found for user_id: $user_id, programme: $programme" . ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : ""));
            throw new Exception('No existing programme found for ' . htmlspecialchars($programme) . '. Please express interest first.');
        }

        $row = $rows[0];
        if ($row['status'] !== 'interested' && $row['status'] !== 'invited') {
            error_log("[signupbroker.php] Invalid programme status for user_id: $user_id, programme: $programme, status: {$row['status']}" . ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : ""));
            throw new Exception('Programme status does not allow broker submission.');
        }

        // Log submitted data for debugging
        error_log("[signupbroker.php] Submitted broker: $broker, server: $server, login: $login, programme: $submitted_programme" . 
                  ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : "") . 
                  ", broker_account_username: $broker_account_username, broker_account_type: $broker_account_type");

        // Begin transaction after all validations
        $pdo->beginTransaction();

        // Update the existing row with broker details
        $query = "
            UPDATE user_programmes 
            SET broker = ?, 
                broker_server = ?, 
                broker_loginid = ?, 
                broker_password = ?, 
                broker_status = 'credential_submitted',
                broker_account_username = ?,
                broker_account_type = ?
            WHERE user_id = ? AND LOWER(programme) = ? 
            AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
        $stmt = $pdo->prepare($query);
        $params = [$broker, $server, $login, $password, $broker_account_username, $broker_account_type, $user_id, $programme_lower];
        if ($subaccount_id !== null) {
            $params[] = $subaccount_id;
        }
        $stmt->execute($params);

        // Verify the update
        if ($stmt->rowCount() === 0) {
            $pdo->rollBack();
            error_log("[signupbroker.php] Failed to update broker details for user_id: $user_id, programme: $programme" . ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : ""));
            throw new Exception('Failed to update broker details. No changes made.');
        }

        $pdo->commit();
        error_log("[signupbroker.php] Updated broker details for user_id: $user_id, programme: $programme, broker: $broker, server: $server, login: $login, broker_account_username: $broker_account_username, broker_account_type: $broker_account_type" . ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : ""));
        header('Location: claiminvite.php?success=credential_submitted&action=link-broker');
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("[signupbroker.php] Error submitting credentials for user_id: $user_id, programme: $programme: " . $e->getMessage());
        $_SESSION['error'] = $e->getMessage();
        header('Location: signupbroker.php?programme=' . urlencode($programme));
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("[signupbroker.php] Database error submitting credentials for user_id: $user_id, programme: $programme: " . $e->getMessage());
        $_SESSION['error'] = 'Database error while submitting credentials. Please try again.';
        header('Location: signupbroker.php?programme=' . urlencode($programme));
    }
    ob_end_clean();
    exit;
}

$error_message = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') : '';
unset($_SESSION['error']);
error_log("[signupbroker.php] Session error: " . ($error_message ?: 'none'));
ob_end_clean();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Recommended Broker</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <?php include 'signupbrokerstyle.php'; ?>
</head>
<body>
<div class="main-container">
    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <div class="broker-container" id="brokerreferalpage">
        <div class="broker-header">
            <div class="exit-btn" onclick="claimInvitePage()">
                <span><i class="fa-solid fa-arrow-left"></i></span>
            </div>
            <h2>BROKERS</h2>
            <div></div>
        </div>
        <div class="broker-item exness" onclick="exnessReferalLink()">
            <span class="broker-icon exness exness-e">E</span>
            <div class="broker-itemname">
                <span class="broker-name exness">Exness</span>
                <div class="broker-type">Sign up with Exness broker</div>
            </div>
            <div class="broker-itemdot"><i class="fa-solid fa-chevron-right"></i></div>
        </div>
        <div class="broker-item">
            <span class="broker-icon"><span class="assexmarkets-a">A</span><span class="assexmarkets-m">M</span></span>
            <div class="broker-itemname">
                <span class="broker-name">Assex Markets</span>
                <div class="broker-type">Sign up with Assex Markets</div>
            </div>
            <div class="broker-itemdot"><i class="fa-solid fa-chevron-right"></i></div>
        </div>
        <?php if ($user_rank === 'unique'): ?>
            <div class="broker-item" onclick="derivReferalLink()">
                <span class="broker-icon deriv">D</span>
                <div class="broker-itemname">
                    <span class="broker-name">Deriv</span>
                    <div class="broker-type">Sign up with Deriv broker</div>
                </div>
                <div class="broker-itemdot"><i class="fa-solid fa-chevron-right"></i></div>
            </div>
            <div class="broker-item" onclick="fundedNextReferalLink()">
                <span class="broker-icon fundednext">F</span>
                <div class="broker-itemname">
                    <span class="broker-name">FundedNext</span>
                    <div class="broker-type">Sign up with FundedNext broker</div>
                </div>
                <div class="broker-itemdot"><i class="fa-solid fa-chevron-right"></i></div>
            </div>
        <?php endif; ?>
        <div><p class="broker-notesteps-title">Connect a broker for <span id="programmetitle"><?php echo htmlspecialchars($programme); ?></span> programme</p></div>
        <div class="broker-notesteps">
            <p class="broker-notesteps-title">Follow these steps:</p>
            <p>Step 1: Click on any of these brokers and register an account with them</p>
            <p>Step 2: After registering, open an MT5 real account</p>
            <p>Step 3: Come back to this page and submit your Broker MT5 account</p>
        </div>
        <div class="ihavebrokerbutton">
            <button onclick="brokerReferralPage()">I have registered with one of these brokers</button>
        </div>
    </div>
    <div class="broker-container" id="signinbrokerpage" style="display: none;">
        <div class="broker-signin">
            <div class="broker-header">
                <div class="back-button" onclick="brokerReferralPage()">
                    <span><i class="fa-solid fa-arrow-left"></i></span>
                </div>
                <h2>Submit MT5 Login</h2>
                <div></div>
            </div>
            <form id="broker-form" method="POST" action="signupbroker.php?programme=<?php echo urlencode($programme); ?>">
                <input type="hidden" name="action" value="submit_credentials">
                <input type="hidden" name="programme" value="<?php echo htmlspecialchars($programme); ?>">
                <input type="hidden" name="subaccount_id" value="<?php echo isset($_SESSION['subaccount_id']) && is_numeric($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : ''; ?>">
                <input type="hidden" name="broker_account_type" value="<?php echo isset($_SESSION['subaccount_id']) && is_numeric($_SESSION['subaccount_id']) ? 'subaccount' : 'main_account'; ?>">
                <div class="broker-select">
                    <label for="broker-select">Broker</label>
                    <select id="broker-select" name="broker" onchange="updateServerOptions()">
                        <option value="" disabled selected>Select a broker</option>
                        <option value="exness">Exness</option>
                        <option value="assexmarkets">Assex Markets</option>
                        <?php if ($user_rank === 'unique'): ?>
                            <option value="deriv">Deriv</option>
                            <option value="fundednext">FundedNext</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="server-input-container">
                    <label for="server-input">Server</label>
                    <input type="text" id="server-input" name="server" placeholder="Enter or select a server" required autocomplete="off">
                    <div id="server-suggestions" class="server-suggestions"></div>
                </div>
                <div>
                    <label for="login-input">Login</label>
                    <input type="number" id="login-input" name="login" placeholder="Enter login ID" required>
                </div>
                <div>
                    <label for="password-input">Password</label>
                    <input type="password" id="password-input" name="password" placeholder="Enter password" required>
                </div>
                <div class="submitbrokerbutton">
                    <button type="button" id="submit-credentials-btn">Submit credentials</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Popup Window -->
<div class="popup-overlay" id="popup-overlay">
    <div class="popup-content" id="popup-content">
        <p class="title">Notice</p>
        <p class="message">Please confirm and make sure your MT5 credentials are accurate to avoid delays for your programme invite</p>
        <p class="credentials" id="popup-credentials"></p>
        <div class="popup-buttons">
            <button class="check-btn" onclick="closePopup()">Check again</button>
            <button class="submit-btn" id="confirm-submit-btn" onclick="document.getElementById('broker-form').submit()">Confirm & Submit</button>
        </div>
    </div>
</div>
<!-- Alert Box -->
<div id="alertBox" class="alert-box"></div>
<script>
    console.log('[signupbroker.php] User rank: <?php echo addslashes($user_rank); ?>');
    console.log('[signupbroker.php] Programme: <?php echo addslashes($programme); ?>');
    console.log('[signupbroker.php] Sub-account ID: <?php echo isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : 'Not set'; ?>');

    // Navigate back to claiminvite.php
    function claimInvitePage() {
        window.location.href = 'claiminvite.php';
    }

    // Toggle between referral and sign-in pages
    function brokerReferralPage() {
        const referralPage = document.getElementById('brokerreferalpage');
        const signinPage = document.getElementById('signinbrokerpage');
        if (referralPage && signinPage) {
            referralPage.style.display = referralPage.style.display === 'none' ? 'block' : 'none';
            signinPage.style.display = signinPage.style.display === 'none' ? 'block' : 'none';
        } else {
            console.error('Broker pages not found');
        }
    }

    // Check if broker and login ID already exist
    async function checkBrokerLogin(broker, login) {
        try {
            const response = await fetch('signup_checkbroker.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ broker: broker, login: login })
            });
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Fetch error:', error);
            showAlert('Network error. Please check your connection and try again.');
            return { error: 'Network error' };
        }
    }

    // Show popup with credentials
    async function showPopup() {
        const brokerSelect = document.getElementById('broker-select');
        const serverInput = document.getElementById('server-input');
        const loginInput = document.getElementById('login-input');
        const passwordInput = document.getElementById('password-input');
        const popupCredentials = document.getElementById('popup-credentials');
        const popupOverlay = document.getElementById('popup-overlay');
        const popupContent = document.getElementById('popup-content');

        if (!brokerSelect || !serverInput || !loginInput || !passwordInput || !popupCredentials || !popupOverlay || !popupContent) {
            console.error('Form elements or popup elements not found');
            showAlert('An error occurred. Please refresh the page.');
            return;
        }

        const broker = brokerSelect.value;
        const server = serverInput.value.trim();
        const login = loginInput.value.trim();
        const password = passwordInput.value;

        if (!broker || !server || !login || !password) {
            showAlert('Please fill in all fields before submitting.');
            return;
        }

        // Check if broker and login ID already exist
        const checkResult = await checkBrokerLogin(broker, login);
        if (checkResult.error) {
            showAlert(checkResult.error || 'Error checking broker credentials. Please try again.');
            return;
        }
        if (checkResult.exists) {
            const brokerName = broker.charAt(0).toUpperCase() + broker.slice(1);
            showAlert(`${brokerName} login ID already in use by an account`);
            return;
        }

        // Sanitize inputs for display to prevent XSS
        const sanitizedBroker = broker.replace(/[<>&;]/g, '');
        const sanitizedServer = server.replace(/[<>&;]/g, '');
        const sanitizedLogin = login.replace(/[<>&;]/g, '');

        // Update popup content
        popupCredentials.innerHTML = `
            <strong>Broker:</strong> ${sanitizedBroker}<br>
            <strong>Server:</strong> ${sanitizedServer}<br>
            <strong>Login:</strong> ${sanitizedLogin}<br>
            <strong>Password:</strong> [Hidden for security]
        `;

        // Ensure popup is visible with correct styling
        popupOverlay.style.display = 'flex'; // Match CSS flex display
        popupContent.classList.remove('hide'); // Remove hide class if present
        setTimeout(() => {
            popupContent.classList.add('show'); // Add show class for animation
        }, 10); // Small delay to ensure DOM updates
    }

    // Close popup
    function closePopup() {
        const popupOverlay = document.getElementById('popup-overlay');
        const popupContent = document.getElementById('popup-content');
        if (popupOverlay && popupContent) {
            popupContent.classList.remove('show');
            popupContent.classList.add('hide');
            setTimeout(() => {
                popupOverlay.style.display = 'none';
                popupContent.classList.remove('hide'); // Reset for next use
            }, 300); // Match CSS transition duration
        }
    }

    // Show alert message
    function showAlert(message) {
        const alertBox = document.getElementById('alertBox');
        if (alertBox) {
            alertBox.textContent = message;
            alertBox.classList.add('show');
            setTimeout(() => {
                alertBox.classList.remove('show');
            }, 3000);
        } else {
            console.error('Alert box not found');
        }
    }

    // External referral links
    function exnessReferalLink() {
        window.open('https://one.exnesstrack.org/a/wik5uchj4j', '_blank');
    }

    function derivReferalLink() {
        window.open('https://www.deriv.com', '_blank');
    }

    function fundedNextReferalLink() {
        window.open('https://www.fundednext.com', '_blank');
    }

    // Attach event listener to Submit credentials button
    document.getElementById('submit-credentials-btn').addEventListener('click', showPopup);

    // Handle session messages
    <?php
    if (isset($_GET['error'])) {
        echo 'showAlert("' . addslashes(urldecode($_GET['error'])) . '");';
    }
    if (isset($_GET['success'])) {
        echo 'showAlert("Credentials submitted successfully");';
    }
    ?>
</script>
<?php include 'showalert.php'; ?>
<?php include 'signupbrokerjs.php'; ?>
</body>
</html>