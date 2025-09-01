<?php
// activities_fetch.php
require_once 'session.php'; // Only include session.php, rely on activities.php for session validation

// Start output buffering to capture any unintended output
ob_start();
header('Content-Type: application/json; charset=UTF-8');

// Enable error reporting for debugging (log only)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Initialize database connection
try {
    $pdo = connectToDatabase();
    error_log("activities_fetch.php: Database connection successful");
} catch (PDOException $e) {
    error_log("activities_fetch.php: Database connection failed - " . $e->getMessage());
    ob_end_clean();
    echo json_encode(['success' => false, 'error' => 'Database connection error.']);
    exit;
}

// Verify user_id is set
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    error_log("activities_fetch.php: Invalid user session, user_id not set");
    ob_end_clean();
    echo json_encode(['success' => false, 'error' => 'Invalid user session.']);
    exit;
}

// Fetch activities
try {
    $subaccount_id = isset($_POST['subaccount_id']) && $_POST['subaccount_id'] !== '' ? (int)$_POST['subaccount_id'] : null;
    error_log("activities_fetch.php: Fetching activities for user_id: {$_SESSION['user_id']}, subaccount_id: " . ($subaccount_id === null ? 'NULL' : $subaccount_id));
    
    $query = "
        SELECT transaction_id, transaction_holder_name, transaction_amount, transaction_type, 
               transaction_status, transaction_to, activity_message, time_stamp, transaction_authority 
        FROM user_activities 
        WHERE user_id = ? AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?") . " 
        ORDER BY time_stamp DESC";
    $stmt = $pdo->prepare($query);
    $params = [$_SESSION['user_id']];
    if ($subaccount_id !== null) {
        $params[] = $subaccount_id;
    }
    $stmt->execute($params);
    $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format activities for JSON response
    $formatted_activities = array_map(function($activity) {
        // Normalize transaction_amount to include "$" if it's a plain number
        $amount = $activity['transaction_amount'] !== null ? $activity['transaction_amount'] : '0';
        if (preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $amount)) {
            $amount = '$' . $amount;
        }
        return [
            'transaction_id' => $activity['transaction_id'] ? htmlspecialchars($activity['transaction_id'], ENT_QUOTES, 'UTF-8') : null,
            'transaction_holder_name' => $activity['transaction_holder_name'] ? htmlspecialchars($activity['transaction_holder_name'], ENT_QUOTES, 'UTF-8') : null,
            'transaction_amount' => htmlspecialchars($amount, ENT_QUOTES, 'UTF-8'),
            'transaction_type' => $activity['transaction_type'] ? htmlspecialchars($activity['transaction_type'], ENT_QUOTES, 'UTF-8') : null,
            'transaction_status' => $activity['transaction_status'] ? htmlspecialchars($activity['transaction_status'], ENT_QUOTES, 'UTF-8') : null,
            'transaction_to' => $activity['transaction_to'] ? htmlspecialchars($activity['transaction_to'], ENT_QUOTES, 'UTF-8') : null,
            'transaction_authority' => $activity['transaction_authority'] ? htmlspecialchars($activity['transaction_authority'], ENT_QUOTES, 'UTF-8') : null,
            'message' => htmlspecialchars($activity['activity_message'], ENT_QUOTES, 'UTF-8'),
            'date' => date('F j, Y', strtotime($activity['time_stamp'])),
            'time' => date('g:i a', strtotime($activity['time_stamp']))
        ];
    }, $activities);

    error_log("activities_fetch.php: Fetched " . count($activities) . " activities");
    ob_end_clean();
    echo json_encode(['success' => true, 'activities' => $formatted_activities]);
} catch (PDOException $e) {
    error_log("activities_fetch.php: Error fetching activities: " . $e->getMessage());
    ob_end_clean();
    echo json_encode(['success' => false, 'error' => 'Error fetching activities: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
}

// Clear output buffer and end
ob_end_flush();
exit;
?>