<?php
// check_broker.php
require_once 'session.php';

// Verify user session
try {
    checkSessionTimeout();
    if (!verifyUserSession()) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid session']);
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Session error']);
    exit;
}

// Get user_id from session
$user_id = $_SESSION['user_id'];

// Connect to database
try {
    $pdo = connectToDatabase();
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection error']);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
$broker = isset($input['broker']) ? trim($input['broker']) : '';
$broker_loginid = isset($input['login']) ? trim($input['login']) : '';

if (empty($broker) || empty($broker_loginid)) {
    http_response_code(400);
    echo json_encode(['error' => 'Broker and login ID are required']);
    exit;
}

// Check if broker and broker_loginid combination exists
try {
    $query = "SELECT COUNT(*) as count FROM user_programmes WHERE broker = ? AND broker_loginid = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$broker, $broker_loginid]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result['count'] > 0) {
        echo json_encode(['exists' => true, 'broker' => $broker]);
    } else {
        echo json_encode(['exists' => false]);
    }
} catch (PDOException $e) {
    error_log("[check_broker.php] Error checking broker and login ID: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
    exit;
}
?>