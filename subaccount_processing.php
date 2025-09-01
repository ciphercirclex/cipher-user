<?php
// subaccount_processing.php
require_once 'session.php'; // Use session.php for session management
require_once 'usersdb.php'; // Include usersdb.php for connectToDatabase()

// Log initial state
error_log("subaccount_processing.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("subaccount_processing.php: Checking session timeout");
    checkSessionTimeout();
    error_log("subaccount_processing.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("subaccount_processing.php: Session verification failed");
        echo json_encode(['success' => false, 'error' => 'Invalid session. Please log in again.']);
        exit;
    }
} catch (Exception $e) {
    error_log("subaccount_processing.php: Session error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Session error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}

// Initialize PDO connection
try {
    $pdo = connectToDatabase();
    error_log("subaccount_processing.php: Database connection successful");
} catch (PDOException $e) {
    error_log("subaccount_processing.php: Database connection error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database connection error']);
    exit;
}

// Check if subaccounts table exists
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'subaccounts'");
    if ($stmt->rowCount() === 0) {
        error_log("subaccount_processing.php: subaccounts table does not exist");
        echo json_encode(['success' => false, 'error' => 'Server error: Subaccounts table not found']);
        exit;
    }
} catch (PDOException $e) {
    error_log("subaccount_processing.php: Error checking subaccounts table: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}

// Validate POST data
$account_name = filter_input(INPUT_POST, 'account_name', FILTER_SANITIZE_STRING);
$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
$password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

if (!$account_name || !$username || !$password) {
    error_log("subaccount_processing.php: Missing required fields - account_name: " . ($account_name ?? 'null') . 
              ", username: " . ($username ?? 'null') . ", password: [hidden]");
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

// Check subaccount limit (e.g., max 20 subaccounts)
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM subaccounts WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    if ($count >= 20) {
        error_log("subaccount_processing.php: Maximum subaccount limit reached for user_id: {$_SESSION['user_id']}");
        echo json_encode(['success' => false, 'error' => 'Maximum subaccount limit reached']);
        exit;
    }
} catch (PDOException $e) {
    error_log("subaccount_processing.php: Error checking subaccount limit: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}

// Check if username is unique in subaccounts table
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM subaccounts WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0) {
        error_log("subaccount_processing.php: Username already exists in subaccounts: $username");
        echo json_encode(['success' => false, 'error' => 'Username already exists']);
        exit;
    }
} catch (PDOException $e) {
    error_log("subaccount_processing.php: Error checking subaccount username: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}

// Check if username is unique in users table
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0) {
        error_log("subaccount_processing.php: Username already exists in users: $username");
        echo json_encode(['success' => false, 'error' => 'Username already exists']);
        exit;
    }
} catch (PDOException $e) {
    error_log("subaccount_processing.php: Error checking users username: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Insert new subaccount
    $stmt = $pdo->prepare("INSERT INTO subaccounts (user_id, username, account_name, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $username, $account_name, $hashed_password]);
    $subaccount_id = $pdo->lastInsertId();
    error_log("subaccount_processing.php: Subaccount created successfully - user_id: {$_SESSION['user_id']}, username: $username, account_name: $account_name, subaccount_id: $subaccount_id");
    echo json_encode(['success' => true, 'message' => 'Subaccount created successfully', 'subaccount_id' => $subaccount_id]);
} catch (PDOException $e) {
    error_log("subaccount_processing.php: Error creating subaccount: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}
?>