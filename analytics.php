<?php
// analytics.php
require_once 'session.php';

// Log initial state
error_log("analytics.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset') . 
          ", user_rank: " . ($_SESSION['user_rank'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("analytics.php: Checking session timeout");
    checkSessionTimeout();
    error_log("analytics.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("analytics.php: Session verification failed");
        $_SESSION['error'] = $_SESSION['error'] ?? 'Invalid session. Please log in again.';
        header('Location: errorlog.php');
        exit;
    }
} catch (Exception $e) {
    error_log("analytics.php: Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Get user_id, username, and programme-related session variables
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
$user_rank = $_SESSION['user_rank'] ?? 'regular';
error_log("analytics.php: Session variables - user_id: $user_id, username: $username, subaccount_id: " . ($subaccount_id ?? 'null') . ", user_rank: $user_rank");

// Initialize database connection
try {
    $pdo = connectToDatabase();
    error_log("analytics.php: Database connection successful");

    // Verify user exists
    $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log("analytics.php: User not found for user_id: $user_id");
        $_SESSION['error'] = 'User not found';
        header('Location: errorlog.php');
        exit;
    }

    // Verify username matches session
    if (trim($user['username']) !== trim($username)) {
        error_log("analytics.php: Username mismatch - db_username: {$user['username']}, session_username: $username");
        $_SESSION['error'] = 'Invalid session username';
        header('Location: errorlog.php');
        exit;
    }

    // Verify subaccount_id if set
    if ($subaccount_id) {
        error_log("analytics.php: Verifying subaccount_id: $subaccount_id for user_id: $user_id");
        $stmt = $pdo->prepare("SELECT subaccount_id FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$subaccount_id, $user_id]);
        if ($stmt->rowCount() === 0) {
            error_log("analytics.php: Invalid subaccount_id: $subaccount_id for user_id: $user_id");
            $_SESSION['error'] = 'Invalid sub-account session';
            header('Location: errorlog.php');
            exit;
        }
        error_log("analytics.php: Subaccount verification successful for subaccount_id: $subaccount_id");
    } else {
        error_log("analytics.php: No subaccount_id set in session");
    }
} catch (PDOException $e) {
    error_log("analytics.php: Database error: " . $e->getMessage());
    $_SESSION['error'] = 'Database connection error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Handle error messages
$error_message = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') : '';
unset($_SESSION['error']);
error_log("analytics.php: Session error: " . ($error_message ?: 'none'));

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
    <title>Programme Analytics</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <?php include_once 'dashboardstyle.php'; ?>
    <?php include_once 'analytics_style.php'; ?>
</head>
<body>
    <div class="main-container">
        <?php include_once 'sidebar.php'; ?>
        <div class="container">
            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <div class="header">Insights & Analytics</div>
            <div class="analytics-container">
                <div class="nav-buttons" id="navButtons">
                    <?php
                    $filters = [
                        'all' => 'All',
                        'linear_returns' => 'Linear Returns',
                        'compounding' => 'Compounding',
                        'low_leverage' => 'Low Leverage',
                        'medium_leverage' => 'Medium Leverage',
                        'high_leverage' => 'High Leverage',
                        'ratio_1' => 'Ratio One',
                        'ratio_3' => 'Ratio Three',
                        'linear_returns_ratio_1' => 'LinearReturns&Ratio1',
                        'linear_returns_ratio_3' => 'LinearReturns&Ratio3',
                        'compounding_ratio_1' => 'Compounding&Ratio1',
                        'compounding_ratio_3' => 'Compounding&Ratio3',
                        'low_linear_returns_ratio_1' => 'LowLinearReturns&Ratio1',
                        'low_linear_returns_ratio_3' => 'LowLinearReturns&Ratio3',
                        'medium_linear_returns_ratio_1' => 'MediumLinearReturns&Ratio1',
                        'medium_linear_returns_ratio_3' => 'MediumLinearReturns&Ratio3',
                        'high_linear_returns_ratio_1' => 'HighLinearReturns&Ratio1',
                        'high_linear_returns_ratio_3' => 'HighLinearReturns&Ratio3',
                        'low_compounding_ratio_1' => 'LowCompounding&Ratio1',
                        'low_compounding_ratio_3' => 'LowCompounding&Ratio3',
                        'medium_compounding_ratio_1' => 'MediumCompounding&Ratio1',
                        'medium_compounding_ratio_3' => 'MediumCompounding&Ratio3',
                        'high_compounding_ratio_1' => 'HighCompounding&Ratio1',
                        'high_compounding_ratio_3' => 'HighCompounding&Ratio3'
                    ];

                    $leverage_filters = [
                        'low_leverage',
                        'medium_leverage',
                        'high_leverage',
                        'low_linear_returns_ratio_1',
                        'low_linear_returns_ratio_3',
                        'medium_linear_returns_ratio_1',
                        'medium_linear_returns_ratio_3',
                        'high_linear_returns_ratio_1',
                        'high_linear_returns_ratio_3',
                        'low_compounding_ratio_1',
                        'low_compounding_ratio_3',
                        'medium_compounding_ratio_1',
                        'medium_compounding_ratio_3',
                        'high_compounding_ratio_1',
                        'high_compounding_ratio_3'
                    ];

                    foreach ($filters as $key => $label) {
                        if (in_array($key, $leverage_filters) && $user_rank !== 'unique') {
                            continue;
                        }
                        echo '<a href="#" data-filter="' . htmlspecialchars($key) . '" class="' . (isset($_GET['filter']) && $_GET['filter'] === $key ? 'active' : '') . '">' . htmlspecialchars($label) . '</a>';
                    }
                    ?>
                </div>
                <div id="analyticsContent">
                    <!-- Programme charts, ROI circles, progress bars, and verification messages will be loaded here via AJAX -->
                </div>
            </div>
            <?php include_once 'portraitnav.php'; ?>
        </div>
    </div>
    <?php include_once 'showalert.php'; ?>
    <?php include_once 'profile.php'; ?>
    <?php include_once 'analyticsjs.php'; ?>
</body>
</html>