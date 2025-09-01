<?php
// setup_category_update.php
require_once 'usersdb.php'; // Database connection
require_once 'session.php'; // Session validation

// Initialize PDO connection
try {
    $pdo = connectToDatabase();
    error_log("setup_category_update.php: Database connection established successfully");
} catch (PDOException $e) {
    error_log("setup_category_update.php: Failed to connect to database: " . $e->getMessage());
    $_SESSION['error'] = 'Database connection error. Please try again.';
    header('Location: errorlog.php');
    exit;
}

// Retrieve and log input data
$user_id = $_POST['user_id'] ?? null;
$programme = $_POST['programme'] ?? '';
$category = $_POST['category'] ?? '';
$returns_options = $_POST['returns_options'] ?? '';
$leverage = $_POST['leverage'] ?? 'Low'; // Default to 'Low' if not provided
$programme_timeframe = $_POST['programme_timeframe'] ?? '';
$returns_method = $_POST['returns_method'] ?? '';
$programme_markets = isset($_POST['programme_markets']) && is_array($_POST['programme_markets']) ? implode(',', $_POST['programme_markets']) : '';
$subaccount_id = $_POST['subaccount_id'] ?? null;
if ($subaccount_id === '') {
    $subaccount_id = null; // Normalize empty string to null
}

// Log raw input data
error_log("setup_category_update.php: Raw input - user_id: " . ($user_id ?? 'null') . 
          ", programme: '$programme', category: '$category', returns_options: '$returns_options', leverage: '$leverage', programme_timeframe: '$programme_timeframe', returns_method: '$returns_method', programme_markets: '$programme_markets', subaccount_id: " . ($subaccount_id ?? 'null'));

// Validate inputs
$valid_programmes = ['Bouncestream', 'Momentum', 'Baseflow', 'Outstream', 'Marketwave', 'Counterforce'];
$valid_categories = ['rewardratio1', 'rewardratio3'];
$valid_returns_options = ['fixed_returns', 'variable_returns'];
$valid_leverage = ['High', 'Medium', 'Low'];
$valid_timeframes = ['5minutes', '15minutes', '30minutes', '1hour'];
$valid_returns_methods = ['linear_returns', 'compounding'];

// Fetch valid markets and initial_balance based on broker
try {
    $query = "SELECT broker, initial_balance FROM user_programmes WHERE user_id = ? AND programme = ? AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
    $stmt = $pdo->prepare($query);
    $params = [$user_id, $programme];
    if ($subaccount_id !== null) {
        $params[] = $subaccount_id;
    }
    $stmt->execute($params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $broker = $result['broker'] ?? null;
    $initial_balance = $result['initial_balance'] ?? 0;
    error_log("setup_category_update.php: Broker fetched: " . ($broker ?? 'not found') . ", initial_balance: $initial_balance");

    $valid_markets = [];
    if ($broker === 'deriv') {
        $all_markets = [
            'volatility10index', 'volatility25index', 'volatility50index', 'volatility75index', 'volatility100index',
            'driftswitchindex30', 'driftswitchindex10', 'driftswitchindex20', 'multistep2index', 'multistep4index'
        ];
        if ($initial_balance < 100) {
            $valid_markets = ['driftswitchindex10', 'driftswitchindex20', 'driftswitchindex30'];
        } elseif ($initial_balance >= 150 && $initial_balance < 200) {
            $valid_markets = ['driftswitchindex10', 'driftswitchindex20', 'driftswitchindex30', 'multistep2index', 'multistep4index'];
        } else {
            $valid_markets = $all_markets;
        }
    } elseif ($broker === 'forex') {
        $all_markets = [
            'usdjpy', 'usdcad', 'usdchf', 'eurusd', 'gbpusd', 'audusd', 'nzdusd', 'xauusd',
            'audjpy', 'audnzd', 'eurchf', 'eurgbp', 'us30', 'nas100', 'eurjpy', 'gbpjpy'
        ];
        if ($initial_balance < 100) {
            $valid_markets = array_diff($all_markets, ['xauusd']);
        } else {
            $valid_markets = $all_markets;
        }
    }

    // Validate programme_markets
    $submitted_markets = explode(',', $programme_markets);
    $invalid_markets = array_diff($submitted_markets, $valid_markets);
    if ($programme_markets === '' || !empty($invalid_markets)) {
        error_log("setup_category_update.php: Invalid or no markets selected: " . ($programme_markets ?: 'none') . ", invalid markets: " . json_encode($invalid_markets));
        $_SESSION['error'] = 'Please select at least one valid market.';
        header('Location: setup.php?programme=' . urlencode($programme) . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
        exit;
    }

    // Validate market selection rules
    if (in_array('xauusd', $submitted_markets)) {
        if ($initial_balance < 200) {
            error_log("setup_category_update.php: XAUUSD selected with initial_balance $initial_balance < 200");
            $_SESSION['error'] = 'Gold (XAUUSD) requires an initial balance of at least 200.';
            header('Location: setup.php?programme=' . urlencode($programme) . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
            exit;
        }
        if (count($submitted_markets) > 1) {
            error_log("setup_category_update.php: XAUUSD selected with other markets: " . json_encode($submitted_markets));
            $_SESSION['error'] = 'You can only invest in Gold with no other markets selected.';
            header('Location: setup.php?programme=' . urlencode($programme) . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
            exit;
        }
    } elseif (count($submitted_markets) > 3) {
        error_log("setup_category_update.php: More than 3 markets selected: " . json_encode($submitted_markets));
        $_SESSION['error'] = 'You can select a maximum of 3 markets.';
        header('Location: setup.php?programme=' . urlencode($programme) . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
        exit;
    }

} catch (PDOException $e) {
    error_log("setup_category_update.php: Error fetching broker or initial_balance: " . $e->getMessage());
    $_SESSION['error'] = 'Database error fetching programme information.';
    header('Location: errorlog.php');
    exit;
}

if (!$user_id || !$programme || !in_array($programme, $valid_programmes) || 
    !in_array($category, $valid_categories) || !in_array($returns_options, $valid_returns_options) || 
    !in_array($leverage, $valid_leverage) || !in_array($programme_timeframe, $valid_timeframes) || 
    !in_array($returns_method, $valid_returns_methods)) {
    error_log("setup_category_update.php: Invalid input - user_id=$user_id, programme=$programme, category=$category, returns_options=$returns_options, leverage=$leverage, programme_timeframe=$programme_timeframe, returns_method=$returns_method");
    $_SESSION['error'] = 'Invalid input data. Please try again.';
    header('Location: setup.php?programme=' . urlencode($programme) . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
    exit;
}

// Verify user_id exists
try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
        error_log("setup_category_update.php: User ID $user_id not found");
        $_SESSION['error'] = 'Invalid user session. Please log in again.';
        header('Location: errorlog.php');
        exit;
    }
} catch (PDOException $e) {
    error_log("setup_category_update.php: Error verifying user_id: " . $e->getMessage());
    $_SESSION['error'] = 'Database error. Please try again.';
    header('Location: errorlog.php');
    exit;
}

// Verify programme exists and check category
try {
    $query = "
        SELECT programme, subaccount_id, category, returns_options, leverage, programme_timeframe, returns_method, programme_markets, status, account_type 
        FROM user_programmes 
        WHERE user_id = ? AND programme = ? 
        AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
    $stmt = $pdo->prepare($query);
    $params = [$user_id, $programme];
    if ($subaccount_id !== null) {
        $params[] = $subaccount_id;
    }
    error_log("setup_category_update.php: Verifying programme with params: " . json_encode($params));
    $stmt->execute($params);
    $existing_record = $stmt->fetch(PDO::FETCH_ASSOC);
    error_log("setup_category_update.php: Verification result - " . json_encode($existing_record));

    if (!$existing_record) {
        error_log("setup_category_update.php: No matching record found for user_id=$user_id, programme=$programme, subaccount_id=" . ($subaccount_id ?? 'null'));
        $_SESSION['error'] = 'Programme not found in the database.';
        header('Location: setup.php?programme=' . urlencode($programme) . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
        exit;
    }

    // Check if category is NULL or 'none' to allow update
    if (!empty($existing_record['category']) && $existing_record['category'] !== 'none') {
        error_log("setup_category_update.php: Programme $programme already has a valid category: {$existing_record['category']} for user_id=$user_id, subaccount_id=" . ($subaccount_id ?? 'null'));
        $_SESSION['error'] = 'Programme setup not required.';
        header('Location: setup.php?programme=' . urlencode($programme) . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
        exit;
    }
} catch (PDOException $e) {
    error_log("setup_category_update.php: Error verifying programme: " . $e->getMessage());
    $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Update category, returns_options, leverage, programme_timeframe, returns_method, and programme_markets
try {
    $query = "
        UPDATE user_programmes 
        SET category = ?, returns_options = ?, leverage = ?, programme_timeframe = ?, returns_method = ?, programme_markets = ? 
        WHERE user_id = ? AND programme = ? 
        AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
    $stmt = $pdo->prepare($query);
    $params = [$category, $returns_options, $leverage, $programme_timeframe, $returns_method, $programme_markets, $user_id, $programme];
    if ($subaccount_id !== null) {
        $params[] = $subaccount_id;
    }
    error_log("setup_category_update.php: Executing UPDATE with params: " . json_encode($params));
    $stmt->execute($params);
    $row_count = $stmt->rowCount();
    error_log("setup_category_update.php: Rows affected: $row_count");

    if ($row_count > 0) {
        error_log("setup_category_update.php: Successfully updated category=$category, returns_options=$returns_options, leverage=$leverage, programme_timeframe=$programme_timeframe, returns_method=$returns_method, programme_markets=$programme_markets for user_id=$user_id, programme=$programme" . 
                  ($subaccount_id !== null ? ", subaccount_id=$subaccount_id" : ""));
        header('Location: index.php?success=' . urlencode("You have successfully updated the configuration for $programme") . 
               ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
        exit;
    } else {
        error_log("setup_category_update.php: No rows updated for user_id=$user_id, programme=$programme" . 
                  ($subaccount_id !== null ? ", subaccount_id=$subaccount_id" : ""));
        // Fetch record for debugging
        $debug_stmt = $pdo->prepare("SELECT programme, subaccount_id, category, returns_options, leverage, programme_timeframe, returns_method, programme_markets, status, account_type FROM user_programmes WHERE user_id = ? AND programme = ? AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?"));
        $debug_params = [$user_id, $programme];
        if ($subaccount_id !== null) {
            $debug_params[] = $subaccount_id;
        }
        $debug_stmt->execute($debug_params);
        $debug_result = $debug_stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log("setup_category_update.php: Debug query result after update attempt: " . json_encode($debug_result));
        $_SESSION['error'] = 'Failed to update programme configuration. Please try again.';
        header('Location: setup.php?programme=' . urlencode($programme) . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : ''));
        exit;
    }
} catch (PDOException $e) {
    error_log("setup_category_update.php: Database error updating programme: " . $e->getMessage());
    $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}
?>