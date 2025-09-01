<?php
// switch_subaccount.php
require_once 'session.php'; // Use session.php instead of verifyuser.php
require_once 'usersdb.php'; // Include usersdb.php for connectToDatabase()

// Log initial state
error_log("switch_subaccount.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("switch_subaccount.php: Checking session timeout");
    checkSessionTimeout();
    error_log("switch_subaccount.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("switch_subaccount.php: Session verification failed");
        echo json_encode(['success' => false, 'error' => 'Invalid session. Please log in again.']);
        exit;
    }
} catch (Exception $e) {
    error_log("switch_subaccount.php: Session error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Session error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}

// Initialize PDO connection
try {
    $pdo = connectToDatabase();
    error_log("switch_subaccount.php: Database connection successful");
} catch (PDOException $e) {
    error_log("switch_subaccount.php: Database connection error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database connection error']);
    exit;
}

// Check if subaccounts table exists
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'subaccounts'");
    if ($stmt->rowCount() === 0) {
        error_log("switch_subaccount.php: subaccounts table does not exist");
        echo json_encode(['success' => false, 'error' => 'Server error: Subaccounts table not found']);
        exit;
    }
} catch (PDOException $e) {
    error_log("switch_subaccount.php: Error checking subaccounts table: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}

// Validate POST data
$subaccount_id = filter_input(INPUT_POST, 'subaccount_id', FILTER_VALIDATE_INT);

if ($subaccount_id === false || $subaccount_id === null) {
    error_log("switch_subaccount.php: Invalid subaccount ID received");
    echo json_encode(['success' => false, 'error' => 'Invalid subaccount ID']);
    exit;
}

try {
    if ($subaccount_id === 0) {
        // Switch to main account
        unset($_SESSION['subaccount_id']);
        unset($_SESSION['active_subaccount']);
        error_log("switch_subaccount.php: Switched to main account for user_id: {$_SESSION['user_id']}");
        echo json_encode(['success' => true]);
    } else {
        // Verify subaccount exists and belongs to the user
        $stmt = $pdo->prepare("SELECT subaccount_id, username, account_name, account_status FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$subaccount_id, $_SESSION['user_id']]);
        $subaccount = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$subaccount) {
            error_log("switch_subaccount.php: Subaccount not found for subaccount_id: $subaccount_id, user_id: {$_SESSION['user_id']}");
            echo json_encode(['success' => false, 'error' => 'Subaccount not found']);
            exit;
        }

        // Check account status
        if ($subaccount['account_status'] === 'suspended') {
            error_log("switch_subaccount.php: Attempt to switch to suspended subaccount_id: $subaccount_id");
            echo json_encode(['success' => false, 'error' => 'Subaccount is suspended']);
            exit;
        } elseif ($subaccount['account_status'] === 'disabled') {
            error_log("switch_subaccount.php: Attempt to switch to disabled subaccount_id: $subaccount_id");
            echo json_encode(['success' => false, 'error' => 'Subaccount is disabled']);
            exit;
        }

        // Set session variables for subaccount
        $_SESSION['subaccount_id'] = $subaccount['subaccount_id'];
        $_SESSION['active_subaccount'] = $subaccount['account_name'];
        error_log("switch_subaccount.php: Switched to subaccount_id: $subaccount_id, account_name: {$subaccount['account_name']}");
        echo json_encode(['success' => true]);
    }
} catch (PDOException $e) {
    error_log("switch_subaccount.php: Error switching account: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}
?>