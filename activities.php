<?php
// activities.php
require_once 'session.php';

// Log initial state
error_log("activities.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset') . 
          ", user_rank: " . ($_SESSION['user_rank'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("activities.php: Checking session timeout");
    checkSessionTimeout();
    error_log("activities.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("activities.php: Session verification failed");
        $_SESSION['error'] = $_SESSION['error'] ?? 'Invalid session. Please log in again.';
        header('Location: errorlog.php');
        exit;
    }
} catch (Exception $e) {
    error_log("activities.php: Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Get user_id, username, and programme-related session variables
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
$user_rank = $_SESSION['user_rank'] ?? 'regular';
error_log("activities.php: Session variables - user_id: $user_id, username: $username, subaccount_id: " . ($subaccount_id ?? 'null') . ", user_rank: $user_rank");

// Initialize database connection
try {
    $pdo = connectToDatabase();
    error_log("activities.php: Database connection successful");

    // Verify user exists
    $stmt = $pdo->prepare("SELECT username, email, account_status FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log("activities.php: User not found for user_id: $user_id");
        $_SESSION['error'] = 'User not found';
        header('Location: errorlog.php');
        exit;
    }

    // Verify username matches session
    if (trim($user['username']) !== trim($username)) {
        error_log("activities.php: Username mismatch - db_username: {$user['username']}, session_username: $username");
        $_SESSION['error'] = 'Invalid session username';
        header('Location: errorlog.php');
        exit;
    }

    // Verify email matches session
    if (trim($user['email']) !== trim($_SESSION['email'])) {
        error_log("activities.php: Email mismatch - db_email: {$user['email']}, session_email: {$_SESSION['email']}");
        $_SESSION['error'] = 'Invalid session email';
        header('Location: errorlog.php');
        exit;
    }

    // Check account status
    if ($user['account_status'] === 'suspended') {
        error_log("activities.php: Account suspended for user_id: $user_id");
        session_unset();
        session_destroy();
        $_SESSION['error'] = 'Your account is suspended.';
        header('Location: login.php');
        exit;
    } elseif ($user['account_status'] === 'disabled') {
        error_log("activities.php: Account disabled for user_id: $user_id");
        session_unset();
        session_destroy();
        $_SESSION['error'] = 'Your account is disabled.';
        header('Location: login.php');
        exit;
    }

    // Verify subaccount_id if set
    if ($subaccount_id) {
        error_log("activities.php: Verifying subaccount_id: $subaccount_id for user_id: $user_id");
        $stmt = $pdo->prepare("SELECT username FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$subaccount_id, $user_id]);
        $subaccount = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$subaccount) {
            error_log("activities.php: Invalid subaccount_id: $subaccount_id for user_id: $user_id");
            $_SESSION['error'] = 'Invalid sub-account session';
            header('Location: errorlog.php');
            exit;
        }
        $active_account_name = $subaccount['username'];
        error_log("activities.php: Subaccount verification successful for subaccount_id: $subaccount_id");
    } else {
        error_log("activities.php: No subaccount_id set in session");
        $active_account_name = $username;
    }
} catch (PDOException $e) {
    error_log("activities.php: Database error: " . $e->getMessage());
    $_SESSION['error'] = 'Database connection error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Handle error messages
$error_message = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') : '';
unset($_SESSION['error']);
error_log("activities.php: Session error: " . ($error_message ?: 'none'));

// Fetch activities for the active account
try {
    $query = "
        SELECT transaction_id, transaction_holder_name, transaction_amount, transaction_type, 
               transaction_status, transaction_to, activity_message, time_stamp, transaction_authority 
        FROM user_activities 
        WHERE user_id = ? AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?") . " 
        ORDER BY time_stamp DESC";
    $stmt = $pdo->prepare($query);
    $params = [$user_id];
    if ($subaccount_id !== null) {
        $params[] = $subaccount_id;
    }
    error_log("activities.php: Executing query with params: " . json_encode($params));
    $stmt->execute($params);
    $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("activities.php: Fetched activities for user_id $user_id" . 
              ($subaccount_id !== null ? ", subaccount_id $subaccount_id" : "") . 
              ": " . (empty($activities) ? 'None' : json_encode($activities)));
} catch (PDOException $e) {
    error_log("activities.php: Error fetching activities: " . $e->getMessage());
    $error_message = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    $activities = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

    /* Define CSS custom properties for light and dark themes */
    :root {
        --body-background: #121212;
        --body-color: #b0c4de;
        --main-content-background: #1e1e1e;
        --activity-container-background: #1e1e1e;
        --activity-header-background: #1e1e1e;
        --activity-header-border: #37474f;
        --activity-header-title-color: #b0c4de;
        --search-bar-background: #1e1e1e;
        --search-input-border: #37474f;
        --search-input-background: #1e1e1e;
        --search-input-color: #b0c4de;
        --search-input-focus-border: #40c4ff;
        --search-input-focus-shadow: rgba(64, 196, 255, 0.3);
        --calendar-box-border: #37474f;
        --calendar-box-background: #1e1e1e;
        --calendar-box-color: #b0c4de;
        --calendar-box-icon-color: #40c4ff;
        --calendar-popup-background: #1e1e1e;
        --calendar-popup-border: #37474f;
        --calendar-popup-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --calendar-header-button-color: #40c4ff;
        --calendar-header-button-hover-color: #4fc3f7;
        --calendar-day-background: #263238;
        --calendar-day-color: #b0c4de;
        --calendar-day-hover-background: #37474f;
        --calendar-day-selected-background: #40c4ff;
        --calendar-day-selected-color: #121212;
        --month-group-background: #1e1e1e;
        --month-group-color: #b0c4de;
        --month-activities-background: #1e1e1e;
        --month-activities-border: #37474f;
        --month-activities-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --activity-div-background: #263238;
        --activity-icon-background: #37474f;
        --activity-icon-color: #40c4ff;
        --activity-holder-color: #b0c4de;
        --activity-details-color: #78909c;
        --activity-amount-color: #2f855a;
        --activity-type-status-color: #78909c;
        --activity-transaction-id-color: #78909c;
        --activity-authority-color: #b0c4de;
        --activity-authority-unauthorised-color: #ef5350;
        --no-activities-background: #1e1e1e;
        --no-activities-border: #37474f;
        --no-activities-color: #78909c;
        --no-previous-activities-background: #1e1e1e;
        --no-previous-activities-color: #78909c;
        --alert-background: #ef5350;
        --alert-color: #ffffff;
    }

    :root[data-theme="light"] {
        --body-background: #ffffff;
        --body-color: #2d3748;
        --main-content-background: #ffffff;
        --activity-container-background: #ffffff;
        --activity-header-background: #ffffff;
        --activity-header-border: #e2e8f0;
        --activity-header-title-color: #2d3748;
        --search-bar-background: #ffffff;
        --search-input-border: #e2e8f0;
        --search-input-background: #ffffff;
        --search-input-color: #2d3748;
        --search-input-focus-border: #2b6cb0;
        --search-input-focus-shadow: rgba(43, 108, 176, 0.2);
        --calendar-box-border: #e2e8f0;
        --calendar-box-background: #ffffff;
        --calendar-box-color: #2d3748;
        --calendar-box-icon-color: #2d3748;
        --calendar-popup-background: #ffffff;
        --calendar-popup-border: #e2e8f0;
        --calendar-popup-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        --calendar-header-button-color: #2b6cb0;
        --calendar-header-button-hover-color: #1a4971;
        --calendar-day-background: #ffffff;
        --calendar-day-color: #2d3748;
        --calendar-day-hover-background: #e6fffa;
        --calendar-day-selected-background: #2b6cb0;
        --calendar-day-selected-color: #ffffff;
        --month-group-background: #ffffff;
        --month-group-color: #2d3748;
        --month-activities-background: #ffffff;
        --month-activities-border: #e2e8f0;
        --month-activities-shadow: 0 0 9px rgb(235, 235, 235);
        --activity-div-background: #ffffff;
        --activity-icon-background: #e6fffa;
        --activity-icon-color: #2b6cb0;
        --activity-holder-color: #2d3748;
        --activity-details-color: #2d3748;
        --activity-amount-color: #2f855a;
        --activity-type-status-color: #718096;
        --activity-transaction-id-color: #718096;
        --activity-authority-color: #2d3748;
        --activity-authority-unauthorised-color: #9b2c2c;
        --no-activities-background: #ffffff;
        --no-activities-border: #e2e8f0;
        --no-activities-color: #718096;
        --no-previous-activities-background: #ffffff;
        --no-previous-activities-color: #718096;
        --alert-background: #fed7d7;
        --alert-color: #9b2c2c;
    }

    * {
        font-family: 'Poppins', sans-serif;
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }

    body {
        display: flex;
        min-height: 100vh;
        background: var(--body-background);
        color: var(--body-color);
        overflow: hidden;
    }

    body::-webkit-scrollbar {
        display: none;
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
        width: 0px;
        background: transparent;
    }

    textarea::-webkit-scrollbar-thumb {
        background: transparent;
    }

    textarea:focus {
        border: none;
    }

    .main-content {
        flex: 1;
        padding: 5px;
        width: 100%;
        background: var(--main-content-background);
        overflow-y: auto;
        max-height: 100vh;
    }
    .main-content::-webkit-scrollbar {
        display: none;
    }

    .activity-container {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        padding: 0;
        background: var(--activity-container-background);
        position: relative;
        height: calc(100vh - 10px);
        display: flex;
        flex-direction: column;
    }

    .activity-header {
        position: sticky;
        top: 0;
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        padding: 15px 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--activity-header-background);
        border-bottom: 1px solid var(--activity-header-border);
        z-index: 1000;
    }

    .activity-header .title {
        font-size: 22px;
        font-weight: 600;
        color: var(--activity-header-title-color);
        font-family: 'Roboto Mono', monospace;
    }

    .search-bar {
        position: sticky;
        top: 60px;
        width: 100%;
        max-width: 1000px;
        margin: 12px auto;
        padding: 0 10px;
        background: var(--search-bar-background);
        z-index: 999;
    }

    .search-bar input {
        width: 100%;
        padding: 10px 15px;
        font-size: 14px;
        border: 1px solid var(--search-input-border);
        border-radius: 8px;
        outline: none;
        transition: border-color 0.2s ease;
        background: var(--search-input-background);
        color: var(--search-input-color);
    }

    .search-bar input:focus {
        border-color: var(--search-input-focus-border);
        box-shadow: 0 0 5px var(--search-input-focus-shadow);
    }

    .calendar-box {
        width: 70px;
        max-width: 200px;
        height: 30px;
        border: 1px solid var(--calendar-box-border);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        color: var(--calendar-box-color);
        margin: 10px 10px 0 10px;
        text-align: left;
        position: relative;
        background: var(--calendar-box-background);
    }

    .calendar-box i {
        margin-left: 5px;
        color: var(--calendar-box-icon-color);
    }

    .calendar-popup {
        position: absolute;
        top: 110px;
        left: 10px;
        background: var(--calendar-popup-background);
        border: 1px solid var(--calendar-popup-border);
        border-radius: 8px;
        padding: 10px;
        z-index: 1001;
        box-shadow: var(--calendar-popup-shadow);
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .calendar-header button {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
        color: var(--calendar-header-button-color);
        transition: color 0.2s ease;
    }

    .calendar-header button:hover {
        color: var(--calendar-header-button-hover-color);
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 30px);
        gap: 5px;
    }

    .calendar-day {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border-radius: 4px;
        color: var(--calendar-day-color);
        background: var(--calendar-day-background);
    }

    .calendar-day:hover {
        background: var(--calendar-day-hover-background);
    }

    .calendar-day.selected {
        background: var(--calendar-day-selected-background);
        color: var(--calendar-day-selected-color);
    }

    .month-group {
        margin: 20px 0 0;
        font-size: 18px;
        font-weight: 600;
        color: var(--month-group-color);
        padding-left: 10px;
        background: var(--month-group-background);
        font-family: 'Roboto Mono', monospace;
    }

    .month-activities {
        box-shadow: var(--month-activities-shadow);
        border-radius: 8px;
        margin: 10px 0;
        padding: 10px;
        background: var(--month-activities-background);
        border: 1px solid var(--month-activities-border);
    }

    .activity-content-area {
        flex: 1;
        overflow-y: auto;
        padding: 0 10px;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .activity-content-area::-webkit-scrollbar {
        display: none;
    }

    .activity-div {
        padding: 12px 10px;
        margin: 8px 0;
        min-height: 100px;
        display: flex;
        align-items: center;
        background: var(--activity-div-background);
        border-radius: 6px;
    }

    .activity-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--activity-icon-background);
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 12px;
        color: var(--activity-icon-color);
        font-size: 18px;
        flex-shrink: 0;
    }

    .activity-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .activity-holder {
        font-size: 16px;
        font-weight: 700;
        color: var(--activity-holder-color);
        margin-bottom: 4px;
        font-family: 'Roboto Mono', monospace;
    }

    .activity-details {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .activity-left {
        display: flex;
        flex-direction: column;
        font-size: 14px;
        color: var(--activity-details-color);
        line-height: 1.5;
    }

    .activity-right {
        display: flex;
        flex-direction: column;
        align-items: center;
        font-size: 14px;
        color: var(--activity-details-color);
        line-height: 1.5;
    }

    .activity-amount {
        font-weight: 600;
        color: var(--activity-amount-color);
    }

    .activity-type-status {
        font-size: 13px;
        color: var(--activity-type-status-color);
    }

    .activity-type-status span {
        text-transform: capitalize;
    }

    .activity-transaction-id {
        font-size: 11px;
        color: var(--activity-transaction-id-color);
    }

    .activity-authority {
        font-size: 12px;
        color: var(--activity-authority-color);
        line-height: 1.5;
    }

    .activity-authority.authorised .icon {
        color: var(--activity-amount-color);
    }

    .activity-authority.unauthorised .icon {
        color: var(--activity-authority-unauthorised-color);
    }

    .activity-authority .icon {
        font-size: 12px;
        margin-left: 4px;
    }

    .no-activities {
        text-align: center;
        padding: 40px;
        font-size: 16px;
        color: var(--no-activities-color);
        background: var(--no-activities-background);
        border: 1px solid var(--no-activities-border);
        border-radius: 8px;
        margin: 20px 0;
    }

    .no-previous-activities {
        text-align: center;
        padding: 20px;
        font-size: 16px;
        color: var(--no-previous-activities-color);
        margin: 20px 0;
        background: var(--no-previous-activities-background);
    }

    .alert.alert-danger {
        padding: 12px;
        margin: 15px 0;
        background: var(--alert-background);
        color: var(--alert-color);
        border: none;
        border-radius: 8px;
    }

    @media screen and (max-width: 600px) {
        .main-content {
            padding: 5px;
            background: var(--main-content-background);
        }

        .activity-container {
            padding: 0;
            height: calc(100vh - 10px);
            background: var(--activity-container-background);
        }

        .activity-header {
            padding: 10px;
            background: var(--activity-header-background);
            border-bottom: 1px solid var(--activity-header-border);
        }

        .activity-header .title {
            font-size: 18px;
            color: var(--activity-header-title-color);
        }

        .search-bar {
            padding: 0 10px;
            top: 50px;
            background: var(--search-bar-background);
        }

        .search-bar input {
            font-size: 12px;
            padding: 8px 12px;
            border: 1px solid var(--search-input-border);
            background: var(--search-input-background);
            color: var(--search-input-color);
        }

        .calendar-box {
            font-size: 12px;
            margin: 10px 10px 0 10px;
            border: 1px solid var(--calendar-box-border);
            background: var(--calendar-box-background);
            color: var(--calendar-box-color);
        }

        .calendar-box i {
            color: var(--calendar-box-icon-color);
        }

        .calendar-popup {
            left: 5px;
            top: 100px;
            background: var(--calendar-popup-background);
            border: 1px solid var(--calendar-popup-border);
            box-shadow: var(--calendar-popup-shadow);
        }

        .calendar-grid {
            grid-template-columns: repeat(7, 25px);
        }

        .calendar-day {
            width: 25px;
            height: 25px;
            font-size: 12px;
            color: var(--calendar-day-color);
            background: var(--calendar-day-background);
        }

        .calendar-day:hover {
            background: var(--calendar-day-hover-background);
        }

        .calendar-day.selected {
            background: var(--calendar-day-selected-background);
            color: var(--calendar-day-selected-color);
        }

        .activity-content-area {
            padding: 0 10px;
        }

        .month-activities {
            padding: 8px;
            background: var(--month-activities-background);
            border: 1px solid var(--month-activities-border);
            box-shadow: var(--month-activities-shadow);
        }

        .activity-div {
            padding: 10px;
            margin: 6px 0;
            min-height: 80px;
            background: var(--activity-div-background);
        }

        .activity-icon {
            width: 32px;
            height: 32px;
            font-size: 16px;
            background: var(--activity-icon-background);
            color: var(--activity-icon-color);
        }

        .activity-holder {
            font-size: 14px;
            color: var(--activity-holder-color);
        }

        .activity-left, .activity-right {
            font-size: 12px;
            color: var(--activity-details-color);
        }

        .activity-amount {
            font-size: 12px;
            color: var(--activity-amount-color);
        }

        .activity-type-status {
            font-size: 11px;
            color: var(--activity-type-status-color);
        }

        .activity-transaction-id {
            font-size: 10px;
            color: var(--activity-transaction-id-color);
        }

        .activity-authority {
            font-size: 10px;
            color: var(--activity-authority-color);
        }

        .activity-authority .icon {
            font-size: 10px;
        }

        .month-group {
            font-size: 16px;
            padding-left: 10px;
            color: var(--month-group-color);
            background: var(--month-group-background);
        }

        .no-previous-activities {
            font-size: 14px;
            padding: 15px;
            color: var(--no-previous-activities-color);
            background: var(--no-previous-activities-background);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const setTheme = () => {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
        };

        setTheme();
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);
    });
</script>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <div class="activity-container">
            <div class="activity-header">
                <span class="title">Activity</span>
            </div>
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Search transactions..." onkeyup="searchTransactions()">
            </div>
            <div class="calendar-box" id="calendarBox">
                <span id="calendarBoxText"><?php echo date('F'); ?></span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="calendar-popup" id="calendarPopup">
                <div class="calendar-header">
                    <button onclick="changeMonth(-1)"><</button>
                    <span id="calendarMonthYear"></span>
                    <button onclick="changeMonth(1)">></button>
                </div>
                <div class="calendar-grid" id="calendarGrid"></div>
            </div>
            <?php if ($error_message) { ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php } ?>
            <div class="activity-content-area" id="activityContentArea">
                <?php if (empty($activities)) { ?>
                    <div class="no-activities">
                        <p>No recent activity</p>
                    </div>
                <?php } else { ?>
                    <?php
                    // Define emoji mapping for transaction types
                    $emoji_map = [
                        'deposit' => '📥',
                        'withdrawal' => '📤',
                        'transfer' => '🔄',
                        'charges' => '💳',
                        'subscription' => '📅',
                        'refund' => '🔙',
                        'payment' => '💵'
                    ];
                    // Group activities by month
                    $grouped_activities = [];
                    foreach ($activities as $activity) {
                        $month = date('F', strtotime($activity['time_stamp']));
                        $grouped_activities[$month][] = $activity;
                    }
                    // Get the earliest month
                    $months = array_keys($grouped_activities);
                    $earliest_month = !empty($months) ? min(array_map('strtotime', array_map(function($m) { return "1 $m 2025"; }, $months))) : null;
                    ?>
                    <?php foreach ($grouped_activities as $month => $month_activities) { ?>
                        <?php if ($month !== 'January' || ($earliest_month && strtotime("1 $month 2025") !== $earliest_month)) { ?>
                            <div class="month-group"><?php echo $month; ?></div>
                            <div class="month-activities">
                                <?php foreach ($month_activities as $activity) { ?>
                                    <div class="activity-div" data-date="<?php echo date('Y-m-d', strtotime($activity['time_stamp'])); ?>">
                                        <div class="activity-icon">
                                            <?php echo $emoji_map[strtolower($activity['transaction_type'] ?? '')] ?? '💰'; ?>
                                        </div>
                                        <div class="activity-content">
                                            <div class="activity-holder">
                                                <?php 
                                                $holder_name = $activity['transaction_holder_name'] ?? '';
                                                echo htmlspecialchars($holder_name === 'N/A' || $holder_name === '' ? 'Unknown Holder' : $holder_name); 
                                                ?>
                                            </div>
                                            <div class="activity-authority <?php echo strtolower($activity['transaction_authority'] ?? '') === 'unauthorised' ? 'unauthorised' : ''; ?>">
                                                <span class="icon">
                                                    <?php if (strtolower($activity['transaction_authority'] ?? '') === 'authorised') { ?>
                                                        <i class="bi bi-check-circle-fill"></i> transaction
                                                    <?php } elseif (strtolower($activity['transaction_authority'] ?? '') === 'unauthorised') { ?>
                                                        <i class="bi bi-exclamation-triangle-fill"></i> transaction
                                                    <?php } ?>
                                                </span>
                                                <?php echo htmlspecialchars(ucfirst($activity['transaction_authority'] ?? 'None')); ?>
                                            </div>
                                            <div class="activity-details">
                                                <div class="activity-left">
                                                    <span class="activity-date"><?php echo date('F j, Y', strtotime($activity['time_stamp'])); ?></span>
                                                    <span class="activity-time"><?php echo date('g:i a', strtotime($activity['time_stamp'])); ?></span>
                                                    <span class="activity-transaction-id">Transaction ID: <?php echo htmlspecialchars($activity['transaction_id'] ?? 'None'); ?></span>
                                                    <span class="activity-type-status">
                                                        <?php echo htmlspecialchars(ucfirst($activity['transaction_type'] ?? 'None')); ?>,
                                                        <?php echo htmlspecialchars(ucfirst($activity['transaction_status'] ?? 'None')); ?>
                                                    </span>
                                                </div>
                                                <div class="activity-right">
                                                    <span class="activity-amount">
                                                        <?php echo htmlspecialchars($activity['transaction_amount'] ?? '0'); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    <?php } ?>
                    <?php if ($earliest_month && strtotime("1 $month 2025") === $earliest_month && $month !== 'January') { ?>
                        <div class="no-previous-activities">
                            <p>No previous activities</p>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php require_once 'activitiesjs.php'; ?>
    <?php include 'notifications.php'; ?>
    <?php include_once 'portraitnav.php'; ?>
</body>
</html>