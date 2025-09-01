<?php
// indexfetch.php
header('Content-Type: application/json');

// Include necessary files
require_once 'session.php';
require_once 'dashboardprogramme.php';

// Function to send JSON response
function sendResponse($success, $data = [], $error = '') {
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'error' => $error
    ]);
    exit;
}

// Log request
error_log("indexfetch.php: Request received - user_id: " . ($_SESSION['user_id'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("indexfetch.php: Checking session timeout");
    checkSessionTimeout();
    error_log("indexfetch.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("indexfetch.php: Session verification failed");
        sendResponse(false, [], 'Invalid session. Please log in again.');
    }
} catch (Exception $e) {
    error_log("indexfetch.php: Session error: " . $e->getMessage());
    sendResponse(false, [], 'Session error: ' . $e->getMessage());
}

// Get session variables
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
$user_rank = $_SESSION['user_rank'] ?? 'regular';
error_log("indexfetch.php: Session variables - user_id: $user_id, username: $username, subaccount_id: " . ($subaccount_id ?? 'null') . ", user_rank: $user_rank");

// Connect to database and fetch programme data
try {
    error_log("indexfetch.php: Attempting database connection");
    $pdo = connectToDatabase();
    error_log("indexfetch.php: Database connection successful");

    // Verify user exists
    $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log("indexfetch.php: User not found for user_id: $user_id");
        sendResponse(false, [], 'User not found');
    }

    // Verify username matches session
    if (trim($user['username']) !== trim($username)) {
        error_log("indexfetch.php: Username mismatch - db_username: {$user['username']}, session_username: $username");
        sendResponse(false, [], 'Invalid session username');
    }

    // Verify subaccount_id if set
    if (isset($_SESSION['subaccount_id'])) {
        error_log("indexfetch.php: Verifying subaccount_id: {$_SESSION['subaccount_id']} for user_id: $user_id");
        $stmt = $pdo->prepare("SELECT subaccount_id FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$_SESSION['subaccount_id'], $user_id]);
        if ($stmt->rowCount() === 0) {
            error_log("indexfetch.php: Invalid subaccount_id: {$_SESSION['subaccount_id']} for user_id: $user_id");
            sendResponse(false, [], 'Invalid sub-account session');
        }
        error_log("indexfetch.php: Subaccount verification successful for subaccount_id: {$_SESSION['subaccount_id']}");
    } else {
        error_log("indexfetch.php: No subaccount_id set in session");
    }

    // Fetch programme data
    $programme_data = getProgrammeStatus($pdo, $user_id, $subaccount_id);
    error_log("indexfetch.php: Programme data fetched - programmes: " . count($programme_data['programmes']) . 
              ", warnings: " . count($programme_data['warnings']) . 
              ", has_suspended: " . ($programme_data['has_suspended'] ? 'true' : 'false') . 
              ", total_returns: {$programme_data['total_returns']}");

    // Send success response with programme data
    sendResponse(true, $programme_data);

} catch (PDOException $e) {
    error_log("indexfetch.php: Database error: " . $e->getMessage());
    sendResponse(false, [], 'Database connection error: ' . $e->getMessage());
}
?>