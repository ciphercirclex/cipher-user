<?php
// index.php
require_once 'session.php'; 

// Log initial state
error_log("index.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset') . 
          ", user_rank: " . ($_SESSION['user_rank'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("index.php: Checking session timeout");
    checkSessionTimeout();
    error_log("index.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("index.php: Session verification failed");
        $_SESSION['error'] = $_SESSION['error'] ?? 'Invalid session. Please log in again.';
        header('Location: errorlog.php');
        exit;
    }
} catch (Exception $e) {
    error_log("index.php: Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Get user_id, username, and programme-related session variables
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
$user_rank = $_SESSION['user_rank'] ?? 'regular';
error_log("index.php: Session variables - user_id: $user_id, username: $username, subaccount_id: " . ($subaccount_id ?? 'null') . ", user_rank: $user_rank");

// Connect to database to fetch user details
try {
    error_log("index.php: Attempting database connection");
    $pdo = connectToDatabase();
    error_log("index.php: Database connection successful");
    
    // Verify user exists
    $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log("index.php: User not found for user_id: $user_id");
        $_SESSION['error'] = 'User not found';
        header('Location: errorlog.php');
        exit;
    }

    // Verify username matches session
    if (trim($user['username']) !== trim($username)) {
        error_log("index.php: Username mismatch - db_username: {$user['username']}, session_username: $username");
        $_SESSION['error'] = 'Invalid session username';
        header('Location: errorlog.php');
        exit;
    }

    // Verify subaccount_id if set
    if (isset($_SESSION['subaccount_id'])) {
        error_log("index.php: Verifying subaccount_id: {$_SESSION['subaccount_id']} for user_id: $user_id");
        $stmt = $pdo->prepare("SELECT subaccount_id FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$_SESSION['subaccount_id'], $user_id]);
        if ($stmt->rowCount() === 0) {
            error_log("index.php: Invalid subaccount_id: {$_SESSION['subaccount_id']} for user_id: $user_id");
            $_SESSION['error'] = 'Invalid sub-account session';
            header('Location: errorlog.php');
            exit;
        }
        error_log("index.php: Subaccount verification successful for subaccount_id: {$_SESSION['subaccount_id']}");
    } else {
        error_log("index.php: No subaccount_id set in session");
    }

    // Fetch programme data and warnings from dashboardprogramme.php
    require_once 'dashboardprogramme.php';
    $programme_data = getProgrammeStatus($pdo, $user_id, $subaccount_id);
    $programmes = $programme_data['programmes'];
    $warnings = $programme_data['warnings'];
    $has_suspended = $programme_data['has_suspended'];
    $total_returns = $programme_data['total_returns'];
    error_log("index.php: Programme data - programmes: " . json_encode($programmes) . 
              ", warnings: " . json_encode($warnings) . 
              ", has_suspended: " . ($has_suspended ? 'true' : 'false') . 
              ", total_returns: $total_returns");

    // Define broker URLs for deposit button in programme display
    $broker_urls = [
        'deriv' => 'https://deriv.com',
        'exness' => 'https://exness.com',
        'assex' => 'https://assexmarket.com',
        'fundednext' => 'https://fundednext.com'
    ];

} catch (PDOException $e) {
    error_log("index.php: Database error: " . $e->getMessage());
    $_SESSION['error'] = 'Database connection error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Check for session error to display
$session_error = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') : '';
unset($_SESSION['error']);
error_log("index.php: Session error: " . ($session_error ?: 'none'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.js"></script>
    <?php include_once 'indexstyle.php'; ?>
</head>
<body>
    <div class="main-container">
        <?php include_once 'sidebar.php'; ?>
        <?php include_once 'portraitnav.php'; ?>
        <div class="container">
            <?php if (verifyUserSession()): ?>
                <div class="header">
                    <div class="profileicon-div">
                        <button onclick="toggleProfileModal()">
                            <i class="fa-solid fa-user"></i> 
                        </button>
                    </div>
                    <div class="exchangeicon-div">
                        <button onclick="openExchangeWindow()">
                            <span class="exchange-text">Exchange</span>
                            <span class="exchange-chevron"><i class="fa-solid fa-circle-chevron-down"></i></span>
                        </button>
                    </div>
                    <div class="notificationicon-div">
                        <button onclick="toggleNotification()"><i class="fa-solid fa-bell"></i></button>
                    </div>
                </div>
                <div class="portfolio-claim-div">
                    <div class="portfolio-div">
                        <div class="portfoliotracker-div"><p>Portfolio Tracker</p></div>
                        <div class="totalreturn-div">
                            <div>
                                <p class="totalreturnsbalance"><span>$</span><span id="totalreturns"><?php echo htmlspecialchars(number_format($total_returns, 2), ENT_QUOTES, 'UTF-8'); ?></span></p>
                                <p class="totalreturns-text">Total Returns</p>
                            </div>
                        </div>
                    </div>
                    <div class="claim-programme-div">
                        <div class="claim-program-icon-text">
                            <div class="claim-programicon-div"><p>📊</p></div>
                            <div class="claim-programtext-div">
                                <p class="claim-programtext-join">Join our exclusive programme today and secure your future returns!</p>
                                <p class="claim-programtext-claim">Claim your invite</p>
                            </div>
                        </div>
                        <div class="claim-programarrow-div">
                            <p><button onclick="location.href='claiminvite.php'"><i class="fa-solid fa-chevron-right"></i></button></p>
                        </div>
                    </div>
                    <?php if (!empty($warnings)): ?>
                        <div class="warning-notification-container">
                            <?php foreach ($warnings as $index => $warning): ?>
                                <?php
                                $warning_class = $warning['message'] === "Your {$warning['programme']} program has been disabled" ? 'disabled' :
                                                ($warning['message'] === "Your programmes streaming have been paused due to violations from {$warning['programme']}" ? 'suspended' :
                                                ($warning['message'] === "Your {$warning['programme']} programme has been paused due to violations" ? 'paused' : 'other'));
                                $is_low_balance = strpos($warning['message'], 'is below initial amount to invest') !== false;
                                ?>
                                <div class="warning-notification" data-index="<?php echo $index; ?>" style="display: <?php echo $index === 0 ? 'flex' : 'none'; ?>" <?php echo $is_low_balance && $warning['button_url'] ? 'onclick="window.open(\''.htmlspecialchars($warning['button_url'], ENT_QUOTES, 'UTF-8').'\', \'_blank\')" style="cursor: pointer;"' : ''; ?>>
                                    <div class="warning-icon">
                                        <p class="warning-warning <?php echo htmlspecialchars($warning_class, ENT_QUOTES, 'UTF-8'); ?>"><i class="<?php echo htmlspecialchars($warning['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i></p>
                                    </div>
                                    <div class="warning-content">
                                        <h2><?php echo htmlspecialchars($warning['message'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                        <p><?php echo htmlspecialchars($warning['sub_message'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                    <?php if ($warning['button_text'] && !$is_low_balance): ?>
                                        <button class="warning-view-btn" onclick="location.href='<?php echo htmlspecialchars($warning['button_url'], ENT_QUOTES, 'UTF-8'); ?>'"><?php echo htmlspecialchars($warning['button_text'], ENT_QUOTES, 'UTF-8'); ?></button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            <?php if (count($warnings) > 1): ?>
                                <div class="warning-navigation">
                                    <button class="warning-nav-btn warning-nav-left" disabled><i class="fa-solid fa-chevron-left"></i></button>
                                    <button class="warning-nav-btn warning-nav-right"><i class="fa-solid fa-chevron-right"></i></button>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="programme-container">
                    <div class="yourprogrammes"><p><?php echo empty($programmes) ? 'No Active programmes' : 'Your programmes'; ?></p></div>
                    <?php if (!$has_suspended && !empty($programmes)): ?>
                        <?php foreach ($programmes as $prog): ?>
                            <div class="programme-div">
                                <div class="program-name-icon">
                                    <p class="program-name"><span class="program-icon"><?php echo htmlspecialchars($prog['icon'], ENT_QUOTES, 'UTF-8'); ?></span><span class="program-name"><?php echo htmlspecialchars($prog['name'], ENT_QUOTES, 'UTF-8'); ?></span></p>
                                    <p class="program-icon" style="display: <?php echo (empty($prog['category']) || strtolower($prog['category']) === 'none' || ($prog['initial_balance'] < 100 && $user_rank === 'regular') || ($prog['initial_balance'] < 12 && $user_rank === 'unique')) ? 'none' : 'block'; ?>"><button onclick="location.href='dashboardprogramme_analyticsview.php?programme=<?php echo urlencode($prog['name']); ?><?php echo $prog['subaccount_id'] !== null ? '&subaccount_id=' . urlencode($prog['subaccount_id']) : ''; ?>'"><i class="fa-solid fa-arrow-right"></i></button></p>
                                </div>
                                <div class="programme-stat">
                                    <?php if (($user_rank === 'regular' && $prog['initial_balance'] < 100) || ($user_rank === 'unique' && $prog['initial_balance'] < 12)): ?>
                                        <div class="programme-total-pnl">
                                            <button class="setup-btn" data-programme="<?php echo htmlspecialchars($prog['name'], ENT_QUOTES, 'UTF-8'); ?>" data-subaccount-id="<?php echo htmlspecialchars($prog['subaccount_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" onclick="window.open('<?php echo htmlspecialchars($broker_urls[strtolower($prog['broker'])] ?? 'deposit.php?programme=' . urlencode($prog['name']) . ($prog['subaccount_id'] !== null ? '&subaccount_id=' . urlencode($prog['subaccount_id']) : '')); ?>', '_blank')">Make Deposit</button>
                                        </div>
                                    <?php elseif (empty($prog['category']) || strtolower($prog['category']) === 'none'): ?>
                                        <div class="programme-total-pnl">
                                            <button class="setup-btn" data-programme="<?php echo htmlspecialchars($prog['name'], ENT_QUOTES, 'UTF-8'); ?>" data-subaccount-id="<?php echo htmlspecialchars($prog['subaccount_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" onclick="location.href='setup.php?programme=<?php echo urlencode($prog['name']); ?><?php echo $prog['subaccount_id'] !== null ? '&subaccount_id=' . urlencode($prog['subaccount_id']) : ''; ?>'">Setup</button>
                                        </div>
                                    <?php else: ?>
                                        <div class="programme-total-pnl">
                                            <div>
                                                <p class="pnl"><span>$</span><span><?php echo htmlspecialchars(number_format($prog['pnl'], 2), ENT_QUOTES, 'UTF-8'); ?></span></p>
                                                <p>Total PnL</p>
                                            </div>
                                        </div>
                                        <div class="programme-total-pnl roi">
                                            <div>
                                                <p class="pnl"><span><?php echo htmlspecialchars(number_format($prog['roi'], 2), ENT_QUOTES, 'UTF-8'); ?></span><span>%</span></p>
                                                <p>ROI</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <?php include_once 'exchangewindow.php'; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php if (verifyUserSession()): ?>
        <?php include_once 'notifications.php'; ?>
        <?php include_once 'profile.php'; ?>
        <?php include_once 'showalert.php'; ?>
        <?php include_once 'dashboardjs.php'; ?>
    <?php endif; ?>
</body>
</html>