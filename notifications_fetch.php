<?php
// notifications_fetch.php
ob_start(); // Start output buffering

require_once 'session.php'; // Include session.php for connectToDatabase()

try {
    $pdo = connectToDatabase();
    error_log("notifications_fetch.php: Database connection successful");
} catch (PDOException $e) {
    error_log("notifications_fetch.php: Database connection failed - " . $e->getMessage());
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => 'Database connection error']);
    exit;
}

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    error_log("notifications_fetch.php: Invalid user session, user_id not set");
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => 'Invalid user session']);
    exit;
}

function extractSubject($message) {
    $message = strtolower($message);
    $subjects = [
        'withdrawal' => 'Withdrawal',
        'transferred' => 'Transfer',
        'deposited' => 'Deposit',
        'payment' => 'Payment',
        'refund' => 'Refund',
        'charge' => 'Charge',
        'subscribed' => 'Subscription',
        'broker credentials' => 'Broker Credentials',
        'account' => 'Account Update',
        'profile' => 'Profile Update',
        'password' => 'Password Change',
        'login' => 'Login Activity',
        'verification' => 'Verification',
        'transaction' => 'Transaction'
    ];

    foreach ($subjects as $key => $value) {
        if (strpos($message, $key) !== false) {
            return $value;
        }
    }

    $words = explode(' ', trim($message));
    return !empty($words) ? ucfirst($words[0]) : 'Notification';
}

try {
    $subaccount_id = isset($_POST['subaccount_id']) && $_POST['subaccount_id'] !== '' ? (int)$_POST['subaccount_id'] : null;
    error_log("notifications_fetch.php: Fetching notifications for user_id: {$_SESSION['user_id']}, subaccount_id: " . ($subaccount_id === null ? 'NULL' : $subaccount_id));
    
    $query = "
        SELECT notification_messages, time_stamp 
        FROM notifications 
        WHERE user_id = ? AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?") . " 
        ORDER BY time_stamp DESC";
    $stmt = $pdo->prepare($query);
    $params = [$_SESSION['user_id']];
    if ($subaccount_id !== null) {
        $params[] = $subaccount_id;
    }
    $stmt->execute($params);
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $formatted_notifications = array_map(function($notification) {
        return [
            'message' => htmlspecialchars($notification['notification_messages'], ENT_QUOTES, 'UTF-8'),
            'subject' => extractSubject($notification['notification_messages']),
            'date' => date('F j, Y', strtotime($notification['time_stamp'])),
            'time' => date('g:ia', strtotime($notification['time_stamp']))
        ];
    }, $notifications);

    error_log("notifications_fetch.php: Fetched " . count($notifications) . " notifications");
    error_log("notifications_fetch.php: JSON response: " . json_encode(['success' => true, 'notifications' => $formatted_notifications], JSON_UNESCAPED_UNICODE));
    
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true, 'notifications' => $formatted_notifications], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (PDOException $e) {
    error_log("notifications_fetch.php: Error fetching notifications: " . $e->getMessage());
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => 'Error fetching notifications: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
} catch (JsonException $e) {
    error_log("notifications_fetch.php: JSON encoding error: " . $e->getMessage());
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => 'JSON encoding error']);
}

ob_end_flush();
exit;
?>