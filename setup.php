<?php
// setup.php
require_once 'session.php';
require_once 'usersdb.php';

// Define constant to allow console.php inclusion
define('DASHBOARD_ACCESS', true);

// Log initial state
error_log("setup.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset') . 
          ", user_rank: " . ($_SESSION['user_rank'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("setup.php: Checking session timeout");
    checkSessionTimeout();
    error_log("setup.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("setup.php: Session verification failed");
        $_SESSION['error'] = $_SESSION['error'] ?? 'Invalid session. Please log in again.';
        header('Location: errorlog.php');
        exit;
    }
} catch (Exception $e) {
    error_log("setup.php: Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Get user_id, username, and programme-related session variables
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
$user_rank = $_SESSION['user_rank'] ?? 'regular';
error_log("setup.php: Session variables - user_id: $user_id, username: $username, subaccount_id: " . ($subaccount_id ?? 'null') . ", user_rank: $user_rank");

// Connect to database to fetch user details
try {
    error_log("setup.php: Attempting database connection");
    $pdo = connectToDatabase();
    error_log("setup.php: Database connection successful");

    // Verify user exists
    $stmt = $pdo->prepare("SELECT id, username, email, account_status, user_rank FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log("setup.php: User not found for user_id: $user_id");
        $_SESSION['error'] = 'User not found';
        header('Location: errorlog.php');
        exit;
    }

    // Verify username and email match session
    if (trim($user['username']) !== trim($username) || trim($user['email']) !== trim($_SESSION['email'])) {
        error_log("setup.php: Session mismatch - db_username: {$user['username']}, session_username: $username, db_email: {$user['email']}, session_email: {$_SESSION['email']}");
        $_SESSION['error'] = 'Invalid session data';
        header('Location: errorlog.php');
        exit;
    }

    // Check account status
    if ($user['account_status'] === 'suspended') {
        error_log("setup.php: Account suspended for user_id: $user_id");
        $_SESSION['error'] = 'Your account is suspended.';
        header('Location: appeal.php');
        exit;
    } elseif ($user['account_status'] === 'disabled') {
        error_log("setup.php: Account disabled for user_id: $user_id");
        $_SESSION['error'] = 'Your account is disabled.';
        header('Location: login.php');
        exit;
    }

    // Verify subaccount_id if set
    if ($subaccount_id) {
        error_log("setup.php: Verifying subaccount_id: $subaccount_id for user_id: $user_id");
        $stmt = $pdo->prepare("SELECT subaccount_id FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$subaccount_id, $user_id]);
        if ($stmt->rowCount() === 0) {
            error_log("setup.php: Invalid subaccount_id: $subaccount_id for user_id: $user_id, falling back to main account");
            $subaccount_id = null;
            $_SESSION['subaccount_id'] = null;
        } else {
            error_log("setup.php: Subaccount verification successful for subaccount_id: $subaccount_id");
        }
    } else {
        error_log("setup.php: No subaccount_id set in session");
    }

} catch (PDOException $e) {
    error_log("setup.php: Database error: " . $e->getMessage());
    $_SESSION['error'] = 'Database connection error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Check if user_programmes table exists
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'user_programmes'");
    if ($stmt->rowCount() === 0) {
        error_log("setup.php: user_programmes table does not exist");
        $_SESSION['error'] = 'Server error: Required database table is missing.';
        header('Location: errorlog.php');
        exit;
    }
} catch (PDOException $e) {
    error_log("setup.php: Error checking user_programmes table: " . $e->getMessage());
    $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Handle error messages
$error_message = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') : '';
unset($_SESSION['error']);
error_log("setup.php: Session error: " . ($error_message ?: 'none'));

// Ensure programme parameter is provided and valid
$valid_programmes = ['Bouncestream', 'Momentum', 'Baseflow', 'Outstream', 'Marketwave', 'Counterforce'];
$programme = isset($_GET['programme']) ? urldecode(trim($_GET['programme'])) : '';
$subaccount_id = isset($_GET['subaccount_id']) ? trim($_GET['subaccount_id']) : ($_SESSION['subaccount_id'] ?? null);
error_log("setup.php: Programme parameter received: '$programme', subaccount_id: " . ($subaccount_id ?? 'null'));
if (!in_array($programme, $valid_programmes)) {
    error_log("setup.php: Invalid programme parameter: '$programme'");
    $_SESSION['error'] = 'Invalid programme selected.';
    header('Location: index.php');
    exit;
}

// Fetch programme data to check status, broker_status, broker, and initial_balance
try {
    $query = "
        SELECT programme, status, broker_status, broker, category, returns_options, returns_method, programme_timeframe, subaccount_id, initial_balance 
        FROM user_programmes 
        WHERE user_id = ? AND programme = ? 
        AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
    $stmt = $pdo->prepare($query);
    $params = [$user_id, $programme];
    if ($subaccount_id !== null) {
        $params[] = $subaccount_id;
    }
    error_log("setup.php: Executing programme query with params: " . json_encode($params));
    $stmt->execute($params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    error_log("setup.php: Programme query result - programme: " . ($result['programme'] ?? 'not found') . 
              ", status: " . ($result['status'] ?? 'not found') . 
              ", broker_status: " . ($result['broker_status'] ?? 'not found') . 
              ", broker: " . ($result['broker'] ?? 'not found') . 
              ", category: " . ($result['category'] ?? 'not found') . 
              ", returns_options: " . ($result['returns_options'] ?? 'not found') . 
              ", returns_method: " . ($result['returns_method'] ?? 'not found') . 
              ", programme_timeframe: " . ($result['programme_timeframe'] ?? 'not found') . 
              ", subaccount_id: " . ($result['subaccount_id'] ?? 'null') . 
              ", initial_balance: " . ($result['initial_balance'] ?? 'not found'));

    // If no result with subaccount_id, try main account
    if (!$result && $subaccount_id !== null) {
        error_log("setup.php: No programme found with subaccount_id $subaccount_id, trying main account");
        $query = "
            SELECT programme, status, broker_status, broker, category, returns_options, returns_method, programme_timeframe, subaccount_id, initial_balance 
            FROM user_programmes 
            WHERE user_id = ? AND programme = ? AND subaccount_id IS NULL";
        $stmt = $pdo->prepare($query);
        $params = [$user_id, $programme];
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        error_log("setup.php: Main account query result - programme: " . ($result['programme'] ?? 'not found') . 
                  ", status: " . ($result['status'] ?? 'not found') . 
                  ", broker_status: " . ($result['broker_status'] ?? 'not found') . 
                  ", broker: " . ($result['broker'] ?? 'not found') . 
                  ", category: " . ($result['category'] ?? 'not found') . 
                  ", returns_options: " . ($result['returns_options'] ?? 'not found') . 
                  ", returns_method: " . ($result['returns_method'] ?? 'not found') . 
                  ", programme_timeframe: " . ($result['programme_timeframe'] ?? 'not found') . 
                  ", subaccount_id: " . ($result['subaccount_id'] ?? 'null') . 
                  ", initial_balance: " . ($result['initial_balance'] ?? 'not found'));
        if ($result) {
            $subaccount_id = null;
            $_SESSION['subaccount_id'] = null;
            error_log("setup.php: Updated session subaccount_id to NULL for main account programme");
        }
    }

    // Check if programme exists
    if (!$result) {
        error_log("setup.php: Programme $programme not found for user_id $user_id" . 
                  ($subaccount_id !== null ? ", subaccount_id $subaccount_id" : ""));
        $debug_stmt = $pdo->prepare("SELECT programme, subaccount_id, category, returns_options, returns_method, programme_timeframe, status, broker, initial_balance FROM user_programmes WHERE user_id = ?");
        $debug_stmt->execute([$user_id]);
        $debug_programmes = $debug_stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log("setup.php: All programmes for user_id $user_id: " . json_encode($debug_programmes));
        $_SESSION['error'] = 'Programme not found.';
        header('Location: index.php');
        exit;
    }

    // Verify subaccount_id matches session's active subaccount
    if ($result['subaccount_id'] !== ($_SESSION['subaccount_id'] ?? null)) {
        error_log("setup.php: Subaccount mismatch - programme subaccount_id: " . ($result['subaccount_id'] ?? 'null') . 
                  ", session subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'null'));
        $_SESSION['error'] = 'Subaccount mismatch for the selected programme.';
        header('Location: index.php');
        exit;
    }

    // Check if programme needs broker setup
    if (in_array($result['status'], ['interested', 'invited']) && 
        in_array($result['broker_status'], [null, 'unverified', 'invalid_credentials', 'invalid_login', 'invalid_password'])) {
        error_log("setup.php: Programme $programme requires broker setup, redirecting to signupbroker.php");
        $message = $result['status'] === 'interested' 
            ? 'Your interest has been submitted, please link your broker account.'
            : 'You have been invited, please link your broker account.';
        $_SESSION['success'] = $message;
        header('Location: signupbroker.php?programme=' . urlencode($programme) . '&success=link_broker' . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
        exit;
    }

    // Verify programme needs setup (category is NULL or 'none')
    if (!empty($result['category']) && $result['category'] !== 'none') {
        error_log("setup.php: Programme $programme already has a valid category: {$result['category']} for user_id $user_id" . 
                  ($subaccount_id !== null ? ", subaccount_id $subaccount_id" : ""));
        $_SESSION['error'] = 'Programme setup not required.';
        header('Location: index.php');
        exit;
    }

    // Fetch initial_balance
    $initial_balance = $result['initial_balance'] ?? 0;
    error_log("setup.php: Initial balance for programme $programme: $initial_balance");

    // Define markets based on broker and initial_balance
    $broker = $result['broker'] ?? null;
    $markets = [];
    if ($broker === 'deriv') {
        $all_markets = [
            'volatility10index' => 'Volatility 10 Index',
            'volatility25index' => 'Volatility 25 Index',
            'volatility50index' => 'Volatility 50 Index',
            'volatility75index' => 'Volatility 75 Index',
            'volatility100index' => 'Volatility 100 Index',
            'driftswitchindex30' => 'Drift Switch Index 30',
            'driftswitchindex10' => 'Drift Switch Index 10',
            'driftswitchindex20' => 'Drift Switch Index 20',
            'multistep2index' => 'Multi Step 2 Index',
            'multistep4index' => 'Multi Step 4 Index'
        ];
        if ($initial_balance < 100) {
            $markets = [
                'driftswitchindex10' => 'Drift Switch Index 10',
                'driftswitchindex20' => 'Drift Switch Index 20',
                'driftswitchindex30' => 'Drift Switch Index 30'
            ];
        } elseif ($initial_balance >= 150 && $initial_balance < 200) {
            $markets = [
                'driftswitchindex10' => 'Drift Switch Index 10',
                'driftswitchindex20' => 'Drift Switch Index 20',
                'driftswitchindex30' => 'Drift Switch Index 30',
                'multistep2index' => 'Multi Step 2 Index',
                'multistep4index' => 'Multi Step 4 Index'
            ];
        } else {
            $markets = $all_markets;
        }
    } elseif ($broker === 'forex') {
        $all_markets = [
            'usdjpy' => 'United States Dollar vs Japanese Yen',
            'usdcad' => 'United States Dollar vs Canadian Dollar',
            'usdchf' => 'United States Dollar vs Swiss Franc',
            'eurusd' => 'Euro vs United States Dollar',
            'gbpusd' => 'United Kingdom Pound vs United States Dollar',
            'audusd' => 'Australian Dollar vs United States Dollar',
            'nzdusd' => 'New Zealand Dollar vs United States Dollar',
            'xauusd' => 'Gold vs United States Dollar',
            'audjpy' => 'Australian Dollar vs Japanese Yen',
            'audnzd' => 'Australian Dollar vs New Zealand Dollar',
            'eurchf' => 'Euro vs Swiss Franc',
            'eurgbp' => 'Euro vs United Kingdom Pound',
            'us30' => 'US 30 Index',
            'nas100' => 'Nasdaq 100 Index',
            'eurjpy' => 'Euro vs Japanese Yen',
            'gbpjpy' => 'United Kingdom Pound vs Japanese Yen'
        ];
        if ($initial_balance < 100) {
            $markets = array_diff_key($all_markets, ['xauusd' => '']);
        } else {
            $markets = $all_markets;
        }
    } else {
        error_log("setup.php: Invalid or missing broker: $broker for programme $programme, user_id $user_id");
        $_SESSION['error'] = 'Invalid broker configuration.';
        header('Location: index.php');
        exit;
    }
    error_log("setup.php: Markets loaded for broker '$broker' with initial_balance $initial_balance: " . json_encode($markets));

} catch (PDOException $e) {
    error_log("setup.php: Error verifying programme: " . $e->getMessage());
    $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

$is_unique_rank = ($user_rank === 'unique');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title><?php echo htmlspecialchars($programme); ?> Setup</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <?php include_once 'showalert.php'; ?>
    <?php include_once 'setupstyle.php'; ?>
</head>
<body>
    <?php if ($error_message) { ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php } ?>
    <div class="popup-overlay" id="popup-overlay"></div>
    <div class="popup" id="popup">
        <h3>Please Note</h3>
        <p>Your <?php echo htmlspecialchars($programme); ?> Contract Point, Investment Returns, Profit Options, Timeframe, and Markets decision will be effective for a 30-day period. Updates or resets are possible after 29 days.</p>
        <div class="popup-buttons">
            <button class="popup-btn decide" id="decide-btn">Cancel</button>
            <button class="popup-btn confirm" id="confirm-btn">Confirm Decision</button>
        </div>
    </div>
    <div class="main-container">
        <?php include_once 'sidebar.php'; ?>
        <div class="container">
            <div class="header">
                <button class="exit-btn" onclick="window.location.href='index.php'"><i class="fa-solid fa-arrow-left"></i></button>
                <h1><span id="programmeidtext"><?php echo htmlspecialchars($programme); ?></span> Setup</h1>
                <div class="header-placeholder"></div>
            </div>
            <form id="setup-form" action="setup_category_update.php" method="POST">
                <input type="hidden" name="programme" value="<?php echo htmlspecialchars($programme); ?>">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                <input type="hidden" name="subaccount_id" value="<?php echo htmlspecialchars($subaccount_id ?? ''); ?>">
                <div class="setup-container">
                    <div class="option-group">
                        <h2>Contract Point</h2>
                        <select id="category-select" name="category" required>
                            <option value="rewardratio1">Balanced Point</option>
                            <option value="rewardratio3">Dynamic Point</option>
                        </select>
                        <div class="option-content" id="steady-content">
                            <p>Balanced Point: Currency contracts are structured with a reward target equaling the risk exposure, enabling swift attainment of contract points in stable market conditions.</p>
                        </div>
                        <div class="option-content" id="aggressive-content" style="display: none;">
                            <p>Dynamic Point: Currency contracts are set with a reward target triple the risk exposure, yielding potentially higher returns but facing increased volatility and an equal probability of reverting to the initial risk level.</p>
                        </div>
                    </div>
                    <div class="option-group returns-method-container">
                        <h2>Investment Returns</h2>
                        <select id="returns-method-select" name="returns_method" required>
                            <option value="linear_returns">Linear Returns</option>
                            <option value="compounding">Compounding</option>
                        </select>
                        <div class="option-content" id="linear-returns-content">
                            <p>Linear Returns: The programme places currency contracts based solely on the initial investment, ensuring a predictable profit stream by isolating risk to the principal, thereby safeguarding accumulated gains.</p>
                        </div>
                        <div class="option-content" id="compounding-content" style="display: none;">
                            <p>Compounding: Contracts leverage both initial investment and profits, reinvesting gains when profits double the initial balance to scale contract sizes, amplifying returns but exposing both principal and profits to heightened market risk.</p>
                        </div>
                    </div>
                    <div class="option-group">
                        <h2>Profit Options</h2>
                        <select id="returns-options-select" name="returns_options" required>
                            <option value="fixed_returns">Fixed Profit</option>
                            <option value="variable_returns">Variable Profit</option>
                        </select>
                        <div class="option-content" id="fixed-returns-content">
                            <p>Fixed Profit: The programme halts currency contract placements once profits double the initial investment, pausing to secure gains equivalent to or exceeding the principal.</p>
                        </div>
                        <div class="option-content" id="variable-returns-content" style="display: none;">
                            <p>Variable Profit: Without a predetermined profit cap, the programme’s currency contract outcomes are driven by market dynamics, allowing returns to fluctuate based on currency market performance.</p>
                        </div>
                    </div>
                    <div class="option-group timeframe-container">
                        <h2>Choose Timeframe for <?php echo htmlspecialchars($programme); ?></h2>
                        <select id="timeframe-select" name="programme_timeframe" required>
                            <option value="5minutes">5 Minutes</option>
                            <option value="15minutes">15 Minutes</option>
                            <option value="30minutes">30 Minutes</option>
                            <option value="1hour">1 Hour</option>
                        </select>
                        <div class="option-content" id="timeframe-5minutes-content">
                            <p>5 Minutes: Frequent contract opportunities arise within a 5-minute cycle, capitalizing on rapid market movements favored by scalping strategies.</p>
                        </div>
                        <div class="option-content" id="timeframe-15minutes-content" style="display: none;">
                            <p>15 Minutes: Contracts executed every 15 minutes balance frequency and stability, capturing short-term market trends with moderate engagement.</p>
                        </div>
                        <div class="option-content" id="timeframe-30minutes-content" style="display: none;">
                            <p>30 Minutes: Contracts placed every 30 minutes target medium-term market trends, offering a measured approach to capitalizing on sustained price movements.</p>
                        </div>
                        <div class="option-content" id="timeframe-1hour-content" style="display: none;">
                            <p>1 Hour: Hourly contract placements prioritize long-term market analysis, optimizing for stable trends with reduced exposure to short-term volatility.</p>
                        </div>
                    </div>
                    <div class="option-group markets-container">
                        <h2>Choose Markets for <?php echo htmlspecialchars($programme); ?></h2>
                        <div class="markets-list">
                            <?php foreach ($markets as $value => $display): ?>
                                <div class="market-option">
                                    <input type="checkbox" id="market-<?php echo htmlspecialchars($value); ?>" name="programme_markets[]" value="<?php echo htmlspecialchars($value); ?>">
                                    <label for="market-<?php echo htmlspecialchars($value); ?>"><?php echo htmlspecialchars($display); ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="option-content" id="markets-content">
                            <p>Select one or more markets to trade within the <?php echo htmlspecialchars($programme); ?> programme.</p>
                        </div>
                    </div>
                    <?php if ($is_unique_rank): ?>
                        <div class="option-group leverage-container">
                            <h2>Leverage</h2>
                            <select id="leverage-select" name="leverage">
                                <option value="High">High</option>
                                <option value="Medium">Medium</option>
                                <option value="Low" selected>Standard</option>
                            </select>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="leverage" value="Low">
                    <?php endif; ?>
                </div>
                <button type="submit" class="finish-btn" id="finish-btn" style="display: none;">Setup <?php echo htmlspecialchars($programme); ?></button>
            </form>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const categorySelect = document.getElementById('category-select');
        const returnsOptionsSelect = document.getElementById('returns-options-select');
        const timeframeSelect = document.getElementById('timeframe-select');
        const returnsMethodSelect = document.getElementById('returns-method-select');
        const marketCheckboxes = document.querySelectorAll('input[name="programme_markets[]"]');
        const steadyContent = document.getElementById('steady-content');
        const aggressiveContent = document.getElementById('aggressive-content');
        const fixedContent = document.getElementById('fixed-returns-content');
        const variableContent = document.getElementById('variable-returns-content');
        const timeframe5MinutesContent = document.getElementById('timeframe-5minutes-content');
        const timeframe15MinutesContent = document.getElementById('timeframe-15minutes-content');
        const timeframe30MinutesContent = document.getElementById('timeframe-30minutes-content');
        const timeframe1HourContent = document.getElementById('timeframe-1hour-content');
        const linearReturnsContent = document.getElementById('linear-returns-content');
        const compoundingContent = document.getElementById('compounding-content');
        const marketsContent = document.getElementById('markets-content');
        const finishBtn = document.getElementById('finish-btn');
        const form = document.getElementById('setup-form');
        const popup = document.getElementById('popup');
        const popupOverlay = document.getElementById('popup-overlay');
        const decideBtn = document.getElementById('decide-btn');
        const confirmBtn = document.getElementById('confirm-btn');
        const programmeText = <?php echo json_encode($programme); ?>;
        const initialBalance = <?php echo json_encode($initial_balance); ?>;
        const broker = <?php echo json_encode($broker); ?>;

        // Pass programme data to JavaScript
        const programmeData = {
            programme: <?php echo json_encode($result['programme'] ?? 'not found'); ?>,
            status: <?php echo json_encode($result['status'] ?? 'not found'); ?>,
            broker_status: <?php echo json_encode($result['broker_status'] ?? 'not found'); ?>,
            broker: <?php echo json_encode($result['broker'] ?? 'not found'); ?>,
            category: <?php echo json_encode($result['category'] ?? 'not found'); ?>,
            returns_options: <?php echo json_encode($result['returns_options'] ?? 'not found'); ?>,
            returns_method: <?php echo json_encode($result['returns_method'] ?? 'not found'); ?>,
            programme_timeframe: <?php echo json_encode($result['programme_timeframe'] ?? 'not found'); ?>,
            subaccount_id: <?php echo json_encode($result['subaccount_id'] ?? null); ?>,
            initial_balance: <?php echo json_encode($result['initial_balance'] ?? 0); ?>
        };
        console.log('Programme data:', programmeData);

        // Function to check for programmes needing broker signup and redirect
        function checkAndRedirectToSignupBroker() {
            const programme = <?php echo json_encode($programme); ?>;
            const status = programmeData.status?.toLowerCase();
            const brokerStatus = programmeData.broker_status?.toLowerCase();
            if ((status === 'interested' || status === 'invited') && 
                (!brokerStatus || brokerStatus === 'unverified' || 
                 brokerStatus === 'invalid_credentials' || 
                 brokerStatus === 'invalid_login' || 
                 brokerStatus === 'invalid_password')) {
                console.log(`Redirecting to signupbroker.php for programme: ${programme}`);
                const message = status === 'interested' 
                    ? 'Your interest has been submitted, please link your broker account.'
                    : 'You have been invited, please link your broker account.';
                showAlert(message);
                setTimeout(() => {
                    window.location.href = `signupbroker.php?programme=${encodeURIComponent(programme)}&success=link_broker<?php echo $subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''; ?>`;
                }, 1000);
                return true;
            }
            return false;
        }

        // Run redirect check on page load
        checkAndRedirectToSignupBroker();

        // Market selection validation
        function validateMarkets() {
            const selectedMarkets = Array.from(marketCheckboxes).filter(cb => cb.checked).map(cb => cb.value);
            const xauusdSelected = selectedMarkets.includes('xauusd');

            // Check maximum market selection
            if (selectedMarkets.length > 3 && !xauusdSelected) {
                showAlert('You can select a maximum of 3 markets.');
                return false;
            }

            // Check xauusd restrictions
            if (xauusdSelected) {
                if (initialBalance < 200) {
                    showAlert('Gold (XAUUSD) requires an initial balance of at least 200.');
                    return false;
                }
                if (selectedMarkets.length > 1) {
                    showAlert('You can only invest in Gold with no other markets selected.');
                    return false;
                }
            }

            return true;
        }

        // Enable/disable market checkboxes based on initial_balance and broker
        function updateMarketAvailability() {
            marketCheckboxes.forEach(checkbox => {
                const marketValue = checkbox.value;
                let isDisabled = false;

                if (broker === 'deriv') {
                    if (initialBalance < 100) {
                        isDisabled = !['driftswitchindex10', 'driftswitchindex20', 'driftswitchindex30'].includes(marketValue);
                    } else if (initialBalance >= 150 && initialBalance < 200) {
                        isDisabled = !['driftswitchindex10', 'driftswitchindex20', 'driftswitchindex30', 'multistep2index', 'multistep4index'].includes(marketValue);
                    }
                } else if (broker === 'forex') {
                    if (initialBalance < 100 && marketValue === 'xauusd') {
                        isDisabled = true;
                    }
                }

                checkbox.disabled = isDisabled;
                const label = checkbox.nextElementSibling;
                label.style.opacity = isDisabled ? '0.5' : '1';
                label.style.cursor = isDisabled ? 'not-allowed' : 'pointer';
                if (isDisabled && checkbox.checked) {
                    checkbox.checked = false;
                }
            });
        }

        // Show finish button when all selections are made
        function updateFinishButton() {
            const hasMarketSelected = Array.from(marketCheckboxes).some(checkbox => checkbox.checked);
            if (categorySelect.value && returnsOptionsSelect.value && timeframeSelect.value && returnsMethodSelect.value && hasMarketSelected && validateMarkets()) {
                finishBtn.style.display = 'block';
                finishBtn.textContent = `Setup ${programmeText}`;
                console.log(`Selections - Contract Point: ${categorySelect.value}, Investment Returns: ${returnsMethodSelect.value}, Profit Options: ${returnsOptionsSelect.value}, Timeframe: ${timeframeSelect.value}, Markets: ${Array.from(marketCheckboxes).filter(cb => cb.checked).map(cb => cb.value).join(', ')}, Programme: ${programmeText}`);
            } else {
                finishBtn.style.display = 'none';
            }
        }

        // Category selection logic
        categorySelect.addEventListener('change', () => {
            steadyContent.style.display = categorySelect.value === 'rewardratio1' ? 'block' : 'none';
            aggressiveContent.style.display = categorySelect.value === 'rewardratio3' ? 'block' : 'none';
            updateFinishButton();
        });

        // Returns Method selection logic
        returnsMethodSelect.addEventListener('change', () => {
            linearReturnsContent.style.display = returnsMethodSelect.value === 'linear_returns' ? 'block' : 'none';
            compoundingContent.style.display = returnsMethodSelect.value === 'compounding' ? 'block' : 'none';
            updateFinishButton();
        });

        // Returns Options selection logic
        returnsOptionsSelect.addEventListener('change', () => {
            fixedContent.style.display = returnsOptionsSelect.value === 'fixed_returns' ? 'block' : 'none';
            variableContent.style.display = returnsOptionsSelect.value === 'variable_returns' ? 'block' : 'none';
            updateFinishButton();
        });

        // Timeframe selection logic
        timeframeSelect.addEventListener('change', () => {
            timeframe5MinutesContent.style.display = timeframeSelect.value === '5minutes' ? 'block' : 'none';
            timeframe15MinutesContent.style.display = timeframeSelect.value === '15minutes' ? 'block' : 'none';
            timeframe30MinutesContent.style.display = timeframeSelect.value === '30minutes' ? 'block' : 'none';
            timeframe1HourContent.style.display = timeframeSelect.value === '1hour' ? 'block' : 'none';
            updateFinishButton();
        });

        // Market checkboxes logic
        marketCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                const selectedMarkets = Array.from(marketCheckboxes).filter(cb => cb.checked).map(cb => cb.value);
                const xauusdCheckbox = Array.from(marketCheckboxes).find(cb => cb.value === 'xauusd');

                if (checkbox.value === 'xauusd' && checkbox.checked) {
                    if (initialBalance < 200) {
                        checkbox.checked = false;
                        showAlert('Gold (XAUUSD) requires an initial balance of at least 200.');
                        updateFinishButton();
                        return;
                    }
                    if (selectedMarkets.length > 1) {
                        checkbox.checked = false;
                        showAlert('You can only invest in Gold with no other markets selected.');
                        updateFinishButton();
                        return;
                    }
                    // Uncheck all other markets
                    marketCheckboxes.forEach(cb => {
                        if (cb.value !== 'xauusd' && cb.checked) {
                            cb.checked = false;
                        }
                    });
                } else if (selectedMarkets.includes('xauusd') && checkbox.value !== 'xauusd' && checkbox.checked) {
                    if (xauusdCheckbox) {
                        xauusdCheckbox.checked = false;
                        showAlert('You can only invest in Gold with no other markets selected.');
                    }
                } else if (selectedMarkets.length > 3) {
                    checkbox.checked = false;
                    showAlert('You can select a maximum of 3 markets.');
                }

                updateFinishButton();
            });
        });

        // Initialize market availability
        updateMarketAvailability();

        // Initialize content display based on default selections
        steadyContent.style.display = categorySelect.value === 'rewardratio1' ? 'block' : 'none';
        aggressiveContent.style.display = categorySelect.value === 'rewardratio3' ? 'block' : 'none';
        linearReturnsContent.style.display = returnsMethodSelect.value === 'linear_returns' ? 'block' : 'none';
        compoundingContent.style.display = returnsMethodSelect.value === 'compounding' ? 'block' : 'none';
        fixedContent.style.display = returnsOptionsSelect.value === 'fixed_returns' ? 'block' : 'none';
        variableContent.style.display = returnsOptionsSelect.value === 'variable_returns' ? 'block' : 'none';
        timeframe5MinutesContent.style.display = timeframeSelect.value === '5minutes' ? 'block' : 'none';
        timeframe15MinutesContent.style.display = timeframeSelect.value === '15minutes' ? 'block' : 'none';
        timeframe30MinutesContent.style.display = timeframeSelect.value === '30minutes' ? 'block' : 'none';
        timeframe1HourContent.style.display = timeframeSelect.value === '1hour' ? 'block' : 'none';
        updateFinishButton();

        // Finish button click handler
        finishBtn.addEventListener('click', (event) => {
            event.preventDefault();
            if (!categorySelect.value || !returnsOptionsSelect.value || !timeframeSelect.value || !returnsMethodSelect.value || !Array.from(marketCheckboxes).some(cb => cb.checked)) {
                showAlert('Please select a contract point, investment returns, profit option, timeframe, and at least one market before finishing setup.');
                return;
            }
            if (!validateMarkets()) {
                return;
            }
            popup.style.display = 'block';
            popupOverlay.style.display = 'block';
            setTimeout(() => {
                popup.classList.add('active');
                popupOverlay.classList.add('active');
            }, 10);
        });

        // Popup close handler
        const closePopup = () => {
            popup.classList.remove('active');
            popupOverlay.classList.remove('active');
            setTimeout(() => {
                popup.style.display = 'none';
                popupOverlay.style.display = 'none';
            }, 300);
        };

        decideBtn.addEventListener('click', closePopup);
        popupOverlay.addEventListener('click', closePopup);

        // Confirm button submits form
        confirmBtn.addEventListener('click', () => {
            if (validateMarkets()) {
                form.submit();
            }
        });

        // Form submission validation
        form.addEventListener('submit', (event) => {
            if (!categorySelect.value || !returnsOptionsSelect.value || !timeframeSelect.value || !returnsMethodSelect.value || !Array.from(marketCheckboxes).some(cb => cb.checked)) {
                event.preventDefault();
                showAlert('Please select a contract point, investment returns, profit option, timeframe, and at least one market before finishing setup.');
                return;
            }
            if (!validateMarkets()) {
                event.preventDefault();
                return;
            }
            console.log('Form submission data:', {
                programme: form.querySelector('[name="programme"]').value,
                user_id: form.querySelector('[name="user_id"]').value,
                subaccount_id: form.querySelector('[name="subaccount_id"]').value,
                category: categorySelect.value,
                returns_method: returnsMethodSelect.value,
                returns_options: returnsOptionsSelect.value,
                programme_timeframe: timeframeSelect.value,
                programme_markets: Array.from(marketCheckboxes).filter(cb => cb.checked).map(cb => cb.value).join(','),
                leverage: form.querySelector('[name="leverage"]').value
            });
        });

        // Handle success/error query parameters
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('success')) {
            showAlert(decodeURIComponent(urlParams.get('success')));
            window.history.replaceState({}, document.title, window.location.pathname + `?programme=${encodeURIComponent('<?php echo $programme; ?>')}${<?php echo $subaccount_id !== null ? "'&subaccount_id=' + encodeURIComponent('$subaccount_id')" : "''"; ?>}`);
        } else if (urlParams.get('error')) {
            showAlert(decodeURIComponent(urlParams.get('error')));
            window.history.replaceState({}, document.title, window.location.pathname + `?programme=${encodeURIComponent('<?php echo $programme; ?>')}${<?php echo $subaccount_id !== null ? "'&subaccount_id=' + encodeURIComponent('$subaccount_id')" : "''"; ?>}`);
        }
    });
    </script>
</body>
</html>