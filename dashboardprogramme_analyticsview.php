<?php
// dashboardprogramme_analyticsview.php
require_once 'session.php';

// Log initial state
error_log("dashboardprogramme_analyticsview.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset') . 
          ", user_rank: " . ($_SESSION['user_rank'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("dashboardprogramme_analyticsview.php: Checking session timeout");
    checkSessionTimeout();
    error_log("dashboardprogramme_analyticsview.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("dashboardprogramme_analyticsview.php: Session verification failed");
        $_SESSION['error'] = $_SESSION['error'] ?? 'Invalid session. Please log in again.';
        header('Location: errorlog.php');
        exit;
    }
} catch (Exception $e) {
    error_log("dashboardprogramme_analyticsview.php: Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Get user_id, username, and programme-related session variables
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
$user_rank = $_SESSION['user_rank'] ?? 'regular';
error_log("dashboardprogramme_analyticsview.php: Session variables - user_id: $user_id, username: $username, subaccount_id: " . ($subaccount_id ?? 'null') . ", user_rank: $user_rank");

// Initialize database connection
try {
    $pdo = connectToDatabase();
    error_log("dashboardprogramme_analyticsview.php: Database connection successful");

    // Verify user exists
    $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log("dashboardprogramme_analyticsview.php: User not found for user_id: $user_id");
        $_SESSION['error'] = 'User not found';
        header('Location: errorlog.php');
        exit;
    }

    // Verify username matches session
    if (trim($user['username']) !== trim($username)) {
        error_log("dashboardprogramme_analyticsview.php: Username mismatch - db_username: {$user['username']}, session_username: $username");
        $_SESSION['error'] = 'Invalid session username';
        header('Location: errorlog.php');
        exit;
    }

    // Verify subaccount_id if set
    if ($subaccount_id) {
        error_log("dashboardprogramme_analyticsview.php: Verifying subaccount_id: $subaccount_id for user_id: $user_id");
        $stmt = $pdo->prepare("SELECT subaccount_id FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$subaccount_id, $user_id]);
        if ($stmt->rowCount() === 0) {
            error_log("dashboardprogramme_analyticsview.php: Invalid subaccount_id: $subaccount_id for user_id: $user_id");
            $_SESSION['error'] = 'Invalid sub-account session';
            header('Location: errorlog.php');
            exit;
        }
        error_log("dashboardprogramme_analyticsview.php: Subaccount verification successful for subaccount_id: $subaccount_id");
    } else {
        error_log("dashboardprogramme_analyticsview.php: No subaccount_id set in session");
    }
} catch (PDOException $e) {
    error_log("dashboardprogramme_analyticsview.php: Database error: " . $e->getMessage());
    $_SESSION['error'] = 'Database connection error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Handle error messages
$error_message = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') : '';
unset($_SESSION['error']);
error_log("dashboardprogramme_analyticsview.php: Session error: " . ($error_message ?: 'none'));

// Validate query parameters
$programme_name = isset($_GET['programme']) ? $_GET['programme'] : '';
$subaccount_id = isset($_GET['subaccount_id']) ? $_GET['subaccount_id'] : null;
$valid_programmes = ['Bouncestream', 'Momentum', 'Baseflow', 'Outstream', 'Marketwave', 'Counterforce'];

if (empty($programme_name) || !in_array($programme_name, $valid_programmes)) {
    $error_message = 'Invalid or missing programme name.';
    error_log("dashboardprogramme_analyticsview.php: Invalid programme name - $programme_name");
}

// Fetch programme data
$programme = null;
if (!$error_message) {
    try {
        $query = "
            SELECT programme, initial_balance, profit_and_loss, current_balance, returns_method, category, returns_options
            FROM user_programmes 
            WHERE user_id = :user_id 
            AND programme = :programme 
            AND status = 'invited' 
            AND broker_status IN ('verified', 'verified_credentials', 'verified_broker_account')
            AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= :subaccount_id");
        $stmt = $pdo->prepare($query);
        $params = [
            ':user_id' => $user_id,
            ':programme' => $programme_name
        ];
        if ($subaccount_id !== null) {
            $params[':subaccount_id'] = $subaccount_id;
        }
        $stmt->execute($params);
        $programme = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$programme) {
            $error_message = "No active programme found for $programme_name.";
            error_log("dashboardprogramme_analyticsview.php: No programme found for user_id: $user_id, programme: $programme_name, subaccount_id: " . ($subaccount_id ?? 'null'));
        } else {
            // Add programme icon
            $programme['icon'] = getProgrammeIcon($programme['programme']);
        }
    } catch (PDOException $e) {
        error_log("dashboardprogramme_analyticsview.php: Error fetching programme: " . $e->getMessage());
        $error_message = 'Error fetching programme data. Please try again.';
    }
}

// Function to get programme icon
function getProgrammeIcon($programme_name) {
    $icons = [
        'Bouncestream' => '⚡',
        'Momentum' => '🚀',
        'Baseflow' => '⚓',
        'Outstream' => '🌠',
        'Marketwave' => '🌊',
        'Counterforce' => '🛡️'
    ];
    return $icons[$programme_name] ?? '🎁';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Programme Analytics - <?php echo htmlspecialchars($programme_name, ENT_QUOTES, 'UTF-8'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <?php include_once 'dashboardstyle.php'; ?>
    <style>
        :root {
            --background: #121212;
            --text-color: #b0c4de;
            --header-background: #1e1e1e;
            --header-text: #b0c4de;
            --header-link: #b0c4de;
            --header-link-hover: #40c4ff;
            --analytics-bg: #1e1e1e;
            --analytics-border: #37474f;
            --analytics-shadow: 0 2px 6px rgba(0, 0, 0, 0.5);
            --analytics-hover-shadow: 0 4px 8px rgba(64, 196, 255, 0.3);
            --analytics-title: #b0c4de;
            --analytics-text: #b0c4de;
            --analytics-subtext: #78909c;
            --activity-bg: #1e1e1e;
            --activity-border: #37474f;
            --activity-shadow: 0 2px 6px rgba(0, 0, 0, 0.5);
            --activity-hover-shadow: 0 4px 8px rgba(64, 196, 255, 0.3);
            --activity-title: #b0c4de;
            --activity-subtext: #78909c;
            --no-programmes: #78909c;
        }

        [data-theme="light"] {
            --background: #fff;
            --text-color: #1c1e21;
            --header-background: #fff;
            --header-text: #1c1e21;
            --header-link: #1c1e21;
            --header-link-hover: #0051ff;
            --analytics-bg: #f8f9fa;
            --analytics-border: #e0e0e0;
            --analytics-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            --analytics-hover-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            --analytics-title: #1c1e21;
            --analytics-text: #1c1e21;
            --analytics-subtext: #666;
            --activity-bg: #f8f9fa;
            --activity-border: #e0e0e0;
            --activity-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            --activity-hover-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            --activity-title: #1c1e21;
            --activity-subtext: #666;
            --no-programmes: #666;
        }

        body, .main-container, .container, .analytics-container {
            background: var(--background);
            color: var(--text-color);
        }

        body {
            overflow: hidden; /* Disable body scrolling */
            margin: 0;
            -webkit-touch-callout: none; /* Prevent zoom on double-tap */
        }

        body::-webkit-scrollbar {
            display: none;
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

        .main-container {
            display: flex;
            min-height: 100vh;
        }

        .container {
            flex: 1;
            overflow: hidden; /* Prevent container from causing body scroll */
            margin-bottom: 60px;
        }

        .analytics-container {
            padding: 15px;
            margin-top: 60px; /* Adjusted to account for fixed header */
            width: 100%;
            max-width: none;
            overflow-y: auto; /* Enable scrolling within analytics-container */
            height: calc(100vh - 60px); /* Set height to fit viewport minus header */
            -webkit-overflow-scrolling: touch; /* Smooth scrolling on mobile */
        }
        .analytics-container::-webkit-scrollbar {
            display: none;
        }

        .header {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            background: var(--header-background);
            color: var(--header-text);
            z-index: 1000; /* Ensure header is above other content */
            padding: 10px 0; /* Add padding for better appearance */
            border-bottom: 1px solid var(--analytics-border);
        }
        .header p{
            margin: 0;
        }

        .header a {
            position: absolute;
            left: 15px; /* Adjusted for better spacing */
            font-size: 20px;
            color: var(--header-link);
            text-decoration: none;
            transition: color 0.2s;
        }

        .header a:hover {
            color: var(--header-link-hover);
        }

        .programme-analytics {
            padding: 10px;
            margin-bottom: 15px;
        }

        .programme-title {
            display: flex;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: var(--analytics-title);
        }

        .programme-icon {
            margin-right: 10px;
        }

        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin-bottom: 15px;
            width: 100%;
        }

        .analytics-item {
            background: var(--analytics-bg);
            border: 1px solid var(--analytics-border);
            border-radius: 8px;
            padding: 20px;
            min-height: 100px;
            text-align: center;
            box-shadow: var(--analytics-shadow);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .analytics-item:hover {
            transform: translateY(-2px);
            box-shadow: var(--analytics-hover-shadow);
        }

        .analytics-item p:first-child {
            font-size: 18px;
            font-weight: bold;
            color: var(--analytics-text);
            margin-bottom: 2px;
        }

        .analytics-item p.current-balance {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .analytics-item p:last-child {
            font-size: 12px;
            color: var(--analytics-subtext);
            margin: 0;
        }

        .activities {
            background: var(--activity-bg);
            padding: 20px ; /* Increased padding for activities */
            margin-bottom: 15px;
            width: 100%;
            border: 1px solid var(--analytics-border);
            border-radius: 5px;
        }

        .activities h3 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: var(--activity-title);
        }

        .activities-container {
            display: flex;
            overflow-x: auto;
            gap: 10px;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .activities-container::-webkit-scrollbar {
            display: none;
        }

        .activity-item {
            background: var(--activity-bg);
            border: 1px solid var(--activity-border);
            border-radius: 8px;
            padding: 15px;
            min-width: 150px;
            text-align: center;
            box-shadow: var(--activity-shadow);
            transition: transform 0.2s, box-shadow 0.2s;
            flex: 0 0 auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .activity-item:hover {
            transform: translateY(-2px);
            box-shadow: var(--activity-hover-shadow);
        }

        .activity-item p:first-child {
            font-size: 16px;
            font-weight: bold;
            color: var(--activity-title);
            margin-bottom: 5px;
        }

        .activity-item p:last-child {
            font-size: 12px;
            color: var(--activity-subtext);
            margin: 0;
        }

        .no-programmes {
            text-align: center;
            font-size: 16px;
            color: var(--no-programmes);
            margin-top: 15px;
        }

        /* Media query for screens up to 600px */
        @media screen and (max-width: 600px) {
            .analytics-container {
                padding: 10px;
                margin-top: 50px; /* Adjusted for smaller header */
                height: calc(100vh - 50px); /* Adjust height for smaller header */
            }
            .header {
                font-size: 20px;
                padding: 8px 0; /* Adjust padding for smaller screens */
            }
            .header a {
                font-size: 18px;
                left: 10px;
            }
            .programme-title {
                font-size: 18px;
                margin-bottom: 8px;
            }
            .programme-icon {
                margin-right: 8px;
                font-size: 14px;
            }
            .analytics-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 8px;
            }
            /* Single column if screen width cannot fit two boxes (approx. <420px) */
            @media screen and (max-width: 420px) {
                .analytics-grid {
                    grid-template-columns: 1fr;
                }
            }
            .analytics-item {
                padding: 15px;
                min-height: 90px;
            }
            .analytics-item p:first-child {
                font-size: 16px;
            }
            .analytics-item p.current-balance {
                font-size: 10px;
            }
            .analytics-item p:last-child {
                font-size: 11px;
            }
            .activities {
                padding: 15px 8px; /* Adjusted padding for smaller screens */
            }
            .activities h3 {
                font-size: 16px;
            }
            .activities-container {
                gap: 8px;
            }
            .activity-item {
                padding: 12px;
                min-width: 130px;
            }
            .activity-item p:first-child {
                font-size: 14px;
            }
            .activity-item p:last-child {
                font-size: 11px;
            }
            .no-programmes {
                font-size: 14px;
                margin-top: 10px;
            }
        }
        .arrowleft {
            margin: 0px 10px;
        }
        .headertitle{
            width: 100%;
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<body data-theme="<?php echo isset($_SESSION['theme_mode']) && $_SESSION['theme_mode'] === 'white' ? 'light' : 'dark'; ?>">
    <div class="main-container">
        <?php include_once 'sidebar.php'; ?>
        <div class="container">
            <div class="header">
                <a href="index.php" class="arrowleft"><i class="bi bi-arrow-left"></i></a>
                 <p class="headertitle"><?php echo htmlspecialchars($programme_name, ENT_QUOTES, 'UTF-8'); ?> Dashboard</p>
            </div>
            <div class="analytics-container">
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <?php if ($programme): ?>
                    <?php
                    // Initialize display values
                    $initial_balance = $programme['initial_balance'] ?? 0.00;
                    $profit_and_loss = $programme['profit_and_loss'] ?? 0.00;
                    $current_balance = $programme['current_balance'] ?? 0.00;

                    // Calculate percentage change
                    $percentage_change = $initial_balance > 0
                        ? (($current_balance - $initial_balance) / $initial_balance * 100)
                        : 0.00;

                    // Determine color for current balance and percentage
                    $current_balance_color = '#1c1e21'; // Default color
                    if ($current_balance > $initial_balance) {
                        $current_balance_color = '#28a745'; // Green
                    } elseif ($current_balance < ($initial_balance / 2)) {
                        $current_balance_color = '#dc3545'; // Red
                    } elseif ($current_balance <= $initial_balance) {
                        $current_balance_color = '#007bff'; // Blue
                    }

                    // Calculate profit split only if profit_and_loss > 19
                    $your_percentage = $profit_and_loss > 19 ? ($profit_and_loss * 0.7) : 0;
                    $server_percentage = $profit_and_loss > 19 ? ($profit_and_loss * 0.3) : 0;

                    // Calculate ROI
                    $roi = $initial_balance > 0
                        ? (($profit_and_loss / $initial_balance) * 100)
                        : 0.00;

                    // Format returns_method
                    $returns_display = $programme['returns_method'] === 'linear_returns' ? 'Linear Returns' : 'Compounding';

                    // Format category
                    $category_display = $programme['category'] === 'ratio_1' ? 'Reward ratio 1' : ($programme['category'] === 'ratio_3' ? 'Reward ratio 3' : $programme['category']);

                    // Format returns_options
                    $returns_options_display = $programme['returns_options'] ?? 'N/A';
                    ?>
                    <div class="programme-analytics">
                        <div class="programme-title">
                            <span class="programme-icon"><?php echo htmlspecialchars($programme['icon'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span><?php echo htmlspecialchars($programme['programme'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="analytics-grid">
                            <div class="analytics-item">
                                <p>$<?php echo htmlspecialchars(number_format($initial_balance, 2), ENT_QUOTES, 'UTF-8'); ?></p>
                                <p class="current-balance" style="color: <?php echo htmlspecialchars($current_balance_color, ENT_QUOTES, 'UTF-8'); ?>;">
                                    $<?php echo htmlspecialchars(number_format($current_balance, 2), ENT_QUOTES, 'UTF-8'); ?>
                                    (<?php echo htmlspecialchars($percentage_change >= 0 ? '+' : '', ENT_QUOTES, 'UTF-8') . number_format($percentage_change, 2); ?>%)
                                </p>
                                <p>Initial Balance</p>
                            </div>
                            <div class="analytics-item">
                                <p><?php echo htmlspecialchars($profit_and_loss >= 0 ? '+' : '', ENT_QUOTES, 'UTF-8') . '$' . number_format($profit_and_loss, 2); ?></p>
                                <p>Profit & Loss</p>
                            </div>
                            <div class="analytics-item">
                                <p>$<?php echo htmlspecialchars(number_format($your_percentage, 2), ENT_QUOTES, 'UTF-8'); ?></p>
                                <p>Your Profit Percentage (70%)</p>
                            </div>
                            <div class="analytics-item">
                                <p>$<?php echo htmlspecialchars(number_format($server_percentage, 2), ENT_QUOTES, 'UTF-8'); ?></p>
                                <p>Server Percentage (30%)</p>
                            </div>
                            <div class="analytics-item">
                                <p><?php echo htmlspecialchars(number_format($roi, 2), ENT_QUOTES, 'UTF-8'); ?>%</p>
                                <p>ROI</p>
                            </div>
                        </div>
                        <div class="activities">
                            <h3>Abilities</h3>
                            <div class="activities-container">
                                <div class="activity-item">
                                    <p><?php echo htmlspecialchars($returns_display, ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p>Returns</p>
                                </div>
                                <div class="activity-item">
                                    <p><?php echo htmlspecialchars($category_display, ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p>Category</p>
                                </div>
                                <div class="activity-item">
                                    <p><?php echo htmlspecialchars($returns_options_display, ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p>Returns Options</p>
                                </div>
                                <div class="activity-item">
                                    <p><?php echo htmlspecialchars(number_format($roi, 2), ENT_QUOTES, 'UTF-8'); ?>%</p>
                                    <p>Performance</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="no-programmes">No analytics available for this programme.</div>
                <?php endif; ?>
            </div>
            <?php include_once 'portraitnav.php'; ?>
        </div>
    </div>
    <?php include_once 'showalert.php'; ?>
    <?php include_once 'profile.php'; ?>
</body>
</html>