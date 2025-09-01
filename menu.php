<?php
// menu.php
require_once 'session.php';

// Log initial state
error_log("menu.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') .
          ", email: " . ($_SESSION['email'] ?? 'unset') .
          ", username: " . ($_SESSION['username'] ?? 'unset') .
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("menu.php: Checking session timeout");
    checkSessionTimeout();
    error_log("menu.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("menu.php: Session verification failed");
        $_SESSION['error'] = 'Invalid session. Please log in again.';
        header('Location: errorlog.php');
        exit;
    }
} catch (Exception $e) {
    error_log("menu.php: Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Initialize PDO connection
try {
    $pdo = connectToDatabase();
    error_log("menu.php: Database connection successful");
} catch (PDOException $e) {
    error_log("menu.php: Database connection error: " . $e->getMessage());
    $_SESSION['error'] = 'Database connection error. Please try again.';
    header('Location: login.php');
    exit;
}

// Define constant to allow console.php inclusion
define('DASHBOARD_ACCESS', true);

// Cleanse session memory
$essential_session_keys = ['user_id', 'email', 'username', 'user_rank', 'subaccount_id', 'active_subaccount', 'subaccount_username', 'last_activity', 'theme_mode'];
foreach ($_SESSION as $key => $value) {
    if (!in_array($key, $essential_session_keys)) {
        unset($_SESSION[$key]);
    }
}
error_log("menu.php: Session cleansed, retained keys: " . json_encode(array_keys($_SESSION)));
error_log("menu.php: Memory usage before rules: " . memory_get_usage() / 1024 / 1024 . " MB");

// Handle error and success messages
$error_message = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') : '';
unset($_SESSION['error']);
$success_message = '';
if (isset($_GET['success']) && $_GET['success'] === 'theme_toggled' && isset($_GET['message'])) {
    $success_message = htmlspecialchars(urldecode($_GET['message']), ENT_QUOTES, 'UTF-8');
}
error_log("menu.php: Error message: " . ($error_message ?: 'none') . ", Success message: " . ($success_message ?: 'none'));

// Apply programme status rules
$user_id = $_SESSION['user_id'];
$subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
try {
    $status_rules_result = include_once 'userprogramme_statusrules.php';
    if ($status_rules_result === false || !is_array($status_rules_result) || !isset($status_rules_result['success']) || !$status_rules_result['success']) {
        error_log("menu.php: Error applying programme status rules: " . ($status_rules_result['error'] ?? 'Unknown error'));
        $_SESSION['error'] = $status_rules_result['error'] ?? 'Error applying programme status rules';
        header('Location: login.php');
        exit;
    }
    $disabled_or_suspended_programmes = $status_rules_result['disabled_or_suspended_programmes'];
    error_log("menu.php: Disabled or suspended programmes: " . json_encode($disabled_or_suspended_programmes));
} catch (Exception $e) {
    error_log("menu.php: Error including userprogramme_statusrules.php: " . $e->getMessage());
    $_SESSION['error'] = 'Error applying programme status rules: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    header('Location: login.php');
    exit;
}
error_log("menu.php: Memory usage after rules: " . memory_get_usage() / 1024 / 1024 . " MB");

// Fetch programme status
include_once 'dashboardprogramme.php';
$programme_data = getProgrammeStatus($pdo, $_SESSION['user_id'], $subaccount_id);
$programmes = $programme_data['programmes'];
$warnings = $programme_data['warnings'];
$has_suspended = $programme_data['has_suspended'];

// Get username and initials
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : 'User';
$name_parts = explode(' ', $username);
$initials = '';
if (count($name_parts) >= 2) {
    $initials = strtoupper(substr($name_parts[0], 0, 1) . substr($name_parts[1], 0, 1));
} elseif (count($name_parts) === 1 && strlen($name_parts[0]) >= 2) {
    $initials = strtoupper(substr($name_parts[0], 0, 2));
} else {
    $initials = strtoupper(substr($username, 0, 1)) . strtoupper(substr($username, 1, 1));
}

// Fetch subaccounts to determine the next account
$subaccounts = [];
$next_account = null;
$next_initials = '';
$next_subaccount_id = 0;
try {
    $stmt = $pdo->prepare("SELECT subaccount_id, username, account_name FROM subaccounts WHERE user_id = ? AND account_status = 'active' ORDER BY subaccount_id ASC");
    $stmt->execute([$_SESSION['user_id']]);
    $subaccounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("menu.php: Fetched " . count($subaccounts) . " active subaccounts for user_id: {$_SESSION['user_id']}");

    // Determine the next account
    if (empty($subaccounts)) {
        // No subaccounts, use main account (no action for repeat button)
        $next_account = null;
    } elseif (!isset($_SESSION['subaccount_id'])) {
        // Main account is active, use first subaccount
        $next_account = $subaccounts[0];
        $next_subaccount_id = $next_account['subaccount_id'];
        $next_initials = strtoupper(substr($next_account['account_name'], 0, 2));
    } else {
        // Find current subaccount in the list
        $current_index = -1;
        for ($i = 0; $i < count($subaccounts); $i++) {
            if ($subaccounts[$i]['subaccount_id'] == $_SESSION['subaccount_id']) {
                $current_index = $i;
                break;
            }
        }
        if ($current_index < count($subaccounts) - 1) {
            // Use next subaccount
            $next_account = $subaccounts[$current_index + 1];
            $next_subaccount_id = $next_account['subaccount_id'];
            $next_initials = strtoupper(substr($next_account['account_name'], 0, 2));
        } else {
            // Last subaccount, use main account
            $next_account = ['subaccount_id' => 0, 'account_name' => $_SESSION['username']];
            $next_subaccount_id = 0;
            $next_initials = $initials;
        }
    }
} catch (PDOException $e) {
    error_log("menu.php: Error fetching subaccounts: " . $e->getMessage());
    $_SESSION['error'] = 'Database error fetching subaccounts';
    header('Location: login.php');
    exit;
}

// Get current theme mode for dynamic menu text
$theme_mode = isset($_SESSION['theme_mode']) ? $_SESSION['theme_mode'] : 'none';
$theme_text = ($theme_mode === 'dark') ? 'Turn on Light Theme' : 'Turn on Dark Theme';
error_log("menu.php: Current theme_mode: $theme_mode, Theme text: $theme_text");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Menu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.js"></script>
<style>
    /* Import Apple system font or fallback */
    @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

    :root {
        --body-background: #1e1e1e; /* Matches --container-background */
        --body-color: #b0c4de;
        --container-background: #1e1e1e;
        --header-background: #1e1e1e;
        --header-border: #37474f;
        --header-color: #b0c4de;
        --switch-account-text-color: #b0c4de;
        --menu-options-background: #1e1e1e;
        --menu-options-border: #37474f;
        --menu-options-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --menu-item-background: #1e1e1e;
        --menu-item-color: #b0c4de;
        --menu-item-hover-background: #37474f;
        --menu-acc-switch-background: #1e1e1e;
        --menu-acc-switch-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --menu-acc-switch-color: #b0c4de;
        --profile-p-background: #40c4ff;
        --profile-p-color: #ffffff;
        --next-account-profile-background: #1e1e1e;
        --next-account-profile-border: #37474f;
        --next-account-profile-color: #b0c4de;
        --next-account-profile-p-background: #37474f;
        --next-account-profile-p-border: #37474f;
        --next-account-profile-p-color: #b0c4de;
        --bi-repeat-color: #78909c;
        --menu-item-icon-color: #40c4ff;
        --menu-text-color: #b0c4de;
        --menu-arrow-color: #78909c;
        --menu-arrow-button-color: #78909c;
        --menu-arrow-button-hover-color: #4fc3f7;
        --logout-button-background: #1e1e1e;
        --logout-button-color: #b0c4de;
        --logout-button-hover-background: #37474f;
        --logout-button-hover-color: #4fc3f7;
        --alert-background: #ef5350;
        --alert-color: #ffffff;
        --body-switch-account-background: #212121ff;
        --footer-background: #1e1e1e;
        --footer-border: #37474f;
        --nav-item-color: #b0c4de;
        --nav-icon-color: #40c4ff;
    }

    :root[data-theme="light"] {
        --body-background: #ffffff; /* Matches --container-background */
        --body-color: #333333;
        --container-background: #ffffff;
        --header-background: #ffffff;
        --header-border: #dddddd;
        --header-color: #333333;
        --switch-account-text-color: #333333;
        --menu-options-background: #ffffff;
        --menu-options-border: #dddddd;
        --menu-options-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        --menu-item-background: #ffffff;
        --menu-item-color: #333333;
        --menu-item-hover-background: #d6e4ff;
        --menu-acc-switch-background: #ffffff;
        --menu-acc-switch-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        --menu-acc-switch-color: #333333;
        --profile-p-background: #4b6cb7;
        --profile-p-color: #ffffff;
        --next-account-profile-background: #ffffff;
        --next-account-profile-border: #000000;
        --next-account-profile-color: #000000;
        --next-account-profile-p-background: #cecece;
        --next-account-profile-p-border: #000000;
        --next-account-profile-p-color: #000000;
        --bi-repeat-color: #606770;
        --menu-item-icon-color: #2a5298;
        --menu-text-color: #333333;
        --menu-arrow-color: #606770;
        --menu-arrow-button-color: #606770;
        --menu-arrow-button-hover-color: #2a5298;
        --logout-button-background: #ffffff;
        --logout-button-color: #333333;
        --logout-button-hover-background: #d6e4ff;
        --logout-button-hover-color: #2a5298;
        --alert-background: #fed7d7;
        --alert-color: #9b2c2c;
        --body-switch-account-background: #eaeaeaff;
        --footer-background: #ffffff;
        --footer-border: #dddddd;
        --nav-item-color: #333333;
        --nav-icon-color: #2a5298;
    }

    :root[data-theme="apple"] {
        --body-background: #ffffff; /* Matches --container-background */
        --body-color: #1d1d1f;
        --container-background: #ffffff;
        --header-background: rgba(255, 255, 255, 0.8);
        --header-border: rgba(0, 0, 0, 0.1);
        --header-color: #1d1d1f;
        --switch-account-text-color: #1d1d1f;
        --menu-options-background: rgba(255, 255, 255, 0.9);
        --menu-options-border: rgba(0, 0, 0, 0.1);
        --menu-options-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        --menu-item-background: transparent;
        --menu-item-color: #1d1d1f;
        --menu-item-hover-background: #f0f0f0;
        --menu-acc-switch-background: rgba(255, 255, 255, 0.9);
        --menu-acc-switch-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        --menu-acc-switch-color: #1d1d1f;
        --profile-p-background: #007aff;
        --profile-p-color: #ffffff;
        --next-account-profile-background: #ffffff;
        --next-account-profile-border: rgba(0, 0, 0, 0.2);
        --next-account-profile-color: #1d1d1f;
        --next-account-profile-p-background: #e0e0e0;
        --next-account-profile-p-border: rgba(0, 0, 0, 0.2);
        --next-account-profile-p-color: #1d1d1f;
        --bi-repeat-color: #6e6e73;
        --menu-item-icon-color: #007aff;
        --menu-text-color: #1d1d1f;
        --menu-arrow-color: #6e6e73;
        --menu-arrow-button-color: #6e6e73;
        --menu-arrow-button-hover-color: #007aff;
        --logout-button-background: transparent;
        --logout-button-color: #ff2d55;
        --logout-button-hover-background: #ff2d55;
        --logout-button-hover-color: #ffffff;
        --alert-background: #ff3b30;
        --alert-color: #ffffff;
        --body-switch-account-background: #e5e5e7;
        --footer-background: rgba(255, 255, 255, 0.9);
        --footer-border: rgba(0, 0, 0, 0.1);
        --nav-item-color: #1d1d1f;
        --nav-icon-color: #007aff;
    }

    * {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }

    body {
        display: flex;
        height: 100vh;
        margin: 0;
        background: var(--body-background);
        color: var(--body-color);
        -webkit-text-size-adjust: none;
        text-size-adjust: none;
        user-select: none;
        touch-action: manipulation;
        overscroll-behavior: none;
        overflow: hidden;
    }
    html {
        -webkit-text-size-adjust: none;
        overflow: hidden; 
    }

    body:has(.switch-account-container.active) {
        background: var(--body-switch-account-background);
    }

    body::-webkit-scrollbar {
        display: none;
    }

    body::-webkit-scrollbar-thumb {
        background: transparent;
    }

    body {
        -webkit-touch-callout: none;
    }

    html {
        -webkit-text-size-adjust: none;
    }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input, select, textarea {
        font-size: 16px;
        -webkit-text-size-adjust: none;
        -moz-text-size-adjust: none;
        -ms-text-size-adjust: none;
        text-size-adjust: none;
    }

    textarea {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        resize: none;
        overflow-y: auto;
    }

    textarea::-webkit-scrollbar {
        display: none;
    }

    textarea::-webkit-scrollbar-thumb {
        background: transparent;
    }

    textarea:focus {
        border: none;
    }

    .main-container {
        display: flex;
        width: 100%;
        height: 100vh;
        overflow: hidden; 
        color: var(--text-color);
    }

    .container {
        width: 100%;
        height: calc(100vh - 60px); 
        overflow-y: auto; 
        overflow-x: hidden; 
        -ms-overflow-style: none;
        scrollbar-width: none;
        padding: 0;
        margin-top: 40px; 
    }

    .container::-webkit-scrollbar {
        display: none;
    }

    .header {
        padding: 15px 0px;
        background: var(--header-background);
        display: flex;
        justify-content: center;
        align-items: center;
        color: var(--header-color);
        position: fixed;
        top: 0;
        width: 78%;
        z-index: 1000;
        backdrop-filter: blur(10px); /* Apple-style blur */
    }

    .switch-accounticon-div {
        font-size: 22px;
        font-weight: 600;
        color: var(--switch-account-text-color);
        display: flex;
        align-items: center;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .switch-account-text {
        font-size: 22px;
        font-weight: 600;
        color: var(--switch-account-text-color);
    }

    .menu-options {
        margin-top: 20px;
        background: var(--menu-options-background);
        border-radius: 14px; /* Slightly larger for Apple look */
        padding: 10px;
        box-shadow: var(--menu-options-shadow);
        border: 1px solid var(--menu-options-border);
    }

    .menu-item {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 15px 10px;
        height: 50px; /* Slightly shorter for Apple aesthetic */
        font-size: 16px;
        color: var(--menu-item-color);
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
        margin: 4px 0;
        background: var(--menu-item-background);
    }

    .menu-item:hover {
        background: var(--menu-item-hover-background);
        transform: translateX(3px); /* Subtler transform */
    }

    .menu-item:active {
        transform: scale(0.98);
    }

    .menu-acc-switch {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 15px;
        height: 70px;
        font-size: 13px;
        color: var(--menu-acc-switch-color);
        border-radius: 14px;
        margin: 5px 0 15px 0;
        background: var(--menu-acc-switch-background);
        box-shadow: var(--menu-acc-switch-shadow);
        cursor: default;
    }

    .profile-p {
        width: 44px; /* Apple-standard size */
        height: 44px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 12px;
        font-size: 18px;
        font-weight: 600;
        color: var(--profile-p-color);
        background: var(--profile-p-background);
        position: relative;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .next-account-profile {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px solid var(--next-account-profile-border);
        margin-right: 10px;
        font-weight: 600;
        padding: 3px;
        color: var(--next-account-profile-color);
        position: relative;
        transition: background 0.3s ease, transform 0.2s ease;
        background: var(--next-account-profile-background);
    }

    .next-account-profile-p {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 8px;
        padding: 2px;
        font-weight: 600;
        color: var(--next-account-profile-p-color);
        background: var(--next-account-profile-p-background);
        position: relative;
        transition: background 0.3s ease, transform 0.2s ease;
        border: 1px solid var(--next-account-profile-p-border);
    }

    .next-account-profile:active {
        transform: scale(0.95);
    }

    .bi-repeat {
        font-size: 28px;
        color: var(--bi-repeat-color);
        cursor: default;
    }

    .menu-item i {
        margin-right: 12px;
        font-size: 20px;
        color: var(--menu-item-icon-color);
    }

    .menu-acc-switch .menu-text {
        font-weight: 600;
        color: var(--menu-text-color);
    }

    .menu-item .menu-text {
        margin-right: auto;
        color: var(--menu-text-color);
        font-weight: 500;
    }

    .menu-arrow {
        margin-left: auto;
        font-size: 16px;
        color: var(--menu-arrow-color);
        display: flex;
        align-items: center;
    }

    .menu-arrow button {
        background: none;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        color: var(--menu-arrow-button-color);
        transition: color 0.3s ease;
    }

    .menu-arrow button:hover {
        color: var(--menu-arrow-button-hover-color);
    }

    .menu-item .menu-arrow {
        color: var(--menu-arrow-color);
    }

    .menu-item .menu-arrow button {
        color: var(--menu-arrow-button-color);
    }

    .menu-item .menu-arrow button:hover {
        color: var(--menu-arrow-button-hover-color);
    }

    .i-p {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-left: 10px;
    }

    footer {
        display: none;
    }

    .logout button {
        width: 100%;
        border: none;
        padding: 10px 0px;
        border-radius: 10px; /* Apple-style rounded corners */
        margin-top: 20px;
        background: var(--logout-button-background);
        color: var(--logout-button-color);
        transition: background 0.3s ease, transform 0.2s ease, color 0.3s ease;
        cursor: pointer;
        font-weight: 600;
    }

    .logout button:hover {
        background: var(--logout-button-hover-background);
        transform: translateX(3px);
        color: var(--logout-button-hover-color);
    }

    .logout button:active {
        transform: scale(0.98);
    }

    .alert.alert-danger {
        padding: 12px;
        margin: 15px 0;
        background: var(--alert-background);
        color: var(--alert-color);
        border: none;
        border-radius: 10px;
    }

    @media screen and (max-width: 600px) {
        .main-container {
            display: block;
            height: 100vh;
            overflow: hidden; 
        }

        .container {
            width: 100%;
            margin-left: 0;
            height: calc(100vh - 60px); /* Adjust for header height */
            overflow-y: auto; /* Enable vertical scrolling */
            overflow-x: hidden; /* Prevent horizontal scrolling */
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .container::-webkit-scrollbar {
            display: none;
        }

        .header {
            padding: 10px 15px;
            justify-content: center;
            background: var(--header-background);
            width: 100%;
            color: var(--header-color);
            border-bottom: 1px solid var(--header-border);
            backdrop-filter: blur(10px);
        }

        .portfolio-claim-div {
            margin-bottom: 150px;
            padding: 0 0px;
        }

        .menu-item {
            font-size: 14px;
            padding: 12px 15px;
            height: 50px;
            background: var(--menu-item-background);
            color: var(--menu-item-color);
        }

        .menu-item:hover {
            background: var(--menu-item-hover-background);
        }

        .menu-acc-switch {
            font-size: 16px;
            padding: 15px;
            height: 70px;
            background: var(--menu-acc-switch-background);
            box-shadow: var(--menu-acc-switch-shadow);
            color: var(--menu-acc-switch-color);
        }

        .menu-item i {
            font-size: 18px;
            color: var(--menu-item-icon-color);
        }

        .profile-p {
            width: 40px;
            height: 40px;
            font-size: 16px;
            background: var(--profile-p-background);
        }

        .next-account-profile {
            width: 32px;
            height: 32px;
            font-size: 14px;
            border: 1px solid var(--next-account-profile-border);
            color: var(--next-account-profile-color);
            background: var(--next-account-profile-background);
        }

        .next-account-profile-p {
            width: 18px;
            height: 18px;
            font-size: 8px;
            padding: 2px;
            font-weight: 600;
            color: var(--next-account-profile-p-color);
            background: var(--next-account-profile-p-background);
            border: 1px solid var(--next-account-profile-p-border);
        }

        .bi-repeat {
            font-size: 24px;
            color: var(--bi-repeat-color);
        }

        .menu-arrow {
            font-size: 14px;
            color: var(--menu-arrow-color);
        }

        .menu-arrow button {
            color: var(--menu-arrow-button-color);
        }

        .menu-arrow button:hover {
            color: var(--menu-arrow-button-hover-color);
        }

        .sidebar {
            display: none;
        }

        footer {
            display: flex;
            position: fixed;
            bottom: 0;
            width: 100%;
            background: var(--footer-background);
            padding: 10px 20px;
            height: 70px;
            justify-content: space-around;
            border-top: 1px solid var(--footer-border);
            z-index: 1000;
            backdrop-filter: blur(10px); /* Apple-style blur */
        }

        .nav-item {
            font-size: 11px;
            text-decoration: none;
            color: var(--nav-item-color);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .nav-icon {
            font-size: 20px;
            color: var(--nav-icon-color);
            margin-bottom: 5px;
        }

        .alert.alert-danger {
            background: var(--alert-background);
            color: var(--alert-color);
        }
    }
</style>

<script>
    // Apply theme synchronously before page render
    (function() {
        // Check for saved user preference, otherwise use system preference
        const savedTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'apple');
        document.documentElement.setAttribute('data-theme', savedTheme);
    })();

    // Monitor for theme changes after page load
    document.addEventListener('DOMContentLoaded', () => {
        const setTheme = () => {
            const savedTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'apple');
            document.documentElement.setAttribute('data-theme', savedTheme);
        };

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);

        // Handle success message from query parameters
        <?php if ($success_message) { ?>
            showAlert('<?php echo $success_message; ?>');
            window.history.replaceState({}, document.title, window.location.pathname);
        <?php } ?>
    });
</script>
</head>
<body>
    <div class="main-container">
        <?php include_once 'sidebar.php'; ?>
        <div class="container">
            <?php if ($error_message) { ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php } ?>
            <div class="header">
                <div class="switch-accounticon-div">
                    <span class="switch-account-text">Menu</span>
                </div>
            </div>

            <div class="portfolio-claim-div">
                <div class="menu-options">
                    <div class="menu-acc-switch">
                        <p class="profile-p"><?php echo $initials; ?></p>
                        <span class="menu-text">@<?php echo isset($_SESSION['active_subaccount']) ? htmlspecialchars($_SESSION['active_subaccount'], ENT_QUOTES, 'UTF-8') : $username; ?></span>
                        <div class="menu-arrow switch-account-div">
                            <?php if ($next_account !== null) { ?>
                                <button onclick="switchToNextAccount(<?php echo $next_subaccount_id; ?>, '<?php echo htmlspecialchars($next_account['account_name'], ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($next_initials, ENT_QUOTES, 'UTF-8'); ?>')">
                                    <div class="next-account-profile"><p class="next-account-profile-p"><?php echo htmlspecialchars($next_initials, ENT_QUOTES, 'UTF-8'); ?></p></div>
                                </button>
                            <?php } else { ?>
                                <button class="inactive-repeat">
                                    <i class="bi bi-repeat"></i>
                                </button>
                            <?php } ?>
                            <button onclick="openSwitchAccountWindow()">
                                <p class="i-p"><i class="fa-solid fa-chevron-down"></i></p>
                            </button>
                        </div>
                    </div>
                    <div class="menu-item">
                        <i class="bi bi-gear"></i><span class="menu-text">Fee Settings</span>
                    </div>
                    <div class="menu-item">
                        <i class="bi bi-person-plus"></i><span class="menu-text">Referral</span>
                    </div>
                    <div class="menu-item">
                        <i class="bi bi-shield-lock"></i><span class="menu-text">Security</span>
                    </div>
                    <div class="menu-item">
                        <i class="bi bi-receipt"></i><span class="menu-text">Transactions</span>
                    </div>
                    <div class="menu-item">
                        <i class="bi bi-gear"></i><span class="menu-text">Settings</span>
                    </div>
                    <div class="menu-item">
                        <i class="bi bi-people"></i><span class="menu-text">Join CIPHER Community</span>
                    </div>
                    <div class="menu-item">
                        <i class="bi bi-headset"></i><span class="menu-text">Customer Service and Support</span>
                    </div>
                    <div class="menu-item">
                        <i class="bi bi-server"></i><span class="menu-text">Server Selection</span>
                    </div>
                    <div class="menu-item" onclick="toggleTheme()" style="display: none;">
                        <i class="bi bi-moon"></i><span class="menu-text"><?php echo $theme_text; ?></span>
                    </div>
                    <div class="logout">
                        <button onclick="location.href='logout.php'">Log out</button>
                    </div>
                </div>
            </div>

            <?php include_once 'switchoverlay.php'; ?>
            <?php include_once 'portraitnav.php'; ?>
            <?php include_once 'showalert.php'; ?>
            <?php include_once 'switchaccount.php'; ?>
            <?php include_once 'createsubaccount.php'; ?>
            <?php include 'notifications.php'; ?>
        </div>
    </div>

    <script>
        // Handle success message from query parameters
        <?php if ($success_message) { ?>
            document.addEventListener('DOMContentLoaded', () => {
                showAlert('<?php echo $success_message; ?>');
                // Clear URL parameters
                window.history.replaceState({}, document.title, window.location.pathname);
            });
        <?php } ?>

        function switchToNextAccount(subaccountId, accountName, initials) {
            // Show overlay with profile and note
            const overlay = document.getElementById('switchOverlay');
            const switchProfile = document.getElementById('switchProfile');
            const switchNote = document.getElementById('switchNote');
            switchProfile.textContent = initials;
            switchNote.textContent = `Switching to ${accountName}`;
            overlay.style.display = 'flex';

            // Perform fetch immediately
            fetch('switch_subaccount.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `subaccount_id=${subaccountId}`
            })
            .then(response => response.json())
            .then(data => {
                // Wait for 3 seconds before hiding overlay and redirecting
                setTimeout(() => {
                    overlay.style.display = 'none';
                    if (data.success) {
                        location.href = 'index.php'; // Redirect to dashboard after overlay is hidden
                    } else {
                        showAlert(data.error || 'Error switching account');
                    }
                }, 2000); // 2000ms = 3 seconds
            })
            .catch(error => {
                console.error('Fetch error:', error);
                // Also wait for 3 seconds before hiding overlay and showing error
                setTimeout(() => {
                    overlay.style.display = 'none';
                    showAlert('Error switching account');
                }, 2000);
            });
        }

        function toggleTheme() {
            fetch('togglemode.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message || 'Theme toggled successfully');
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                } else {
                    showAlert(data.message || 'Error toggling theme');
                }
            })
            .catch(error => {
                console.error('Error toggling theme:', error);
                showAlert('Error toggling theme');
            });
        }
    </script>
</body>
</html>