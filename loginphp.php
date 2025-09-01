<?php
require_once 'usersdb.php';
header('Content-Type: application/json');

try {
    $pdo = connectToDatabase();
    error_log("loginphp.php: Database connection successful");

    if (!isset($_POST['identifier']) || !isset($_POST['password']) || empty(trim($_POST['identifier'])) || empty(trim($_POST['password']))) {
        error_log("loginphp.php: Missing identifier or password");
        echo json_encode(['success' => false, 'message' => 'Username or email and password are required']);
        exit;
    }

    $identifier = trim($_POST['identifier']);
    $password = trim($_POST['password']);
    $isEmail = filter_var($_POST['isEmail'] ?? 'false', FILTER_VALIDATE_BOOLEAN);
    $timezone = trim($_POST['timezone'] ?? 'Unknown');
    error_log("loginphp.php: Processing login for identifier: $identifier, isEmail: $isEmail");

    $emailRegex = '/^[\w\.-]+@[\w\.-]+\.\w+$/';
    $usernameRegex = '/^[a-zA-Z0-9_-]{3,20}$/';
    if (!preg_match($emailRegex, $identifier) && !preg_match($usernameRegex, $identifier)) {
        error_log("loginphp.php: Invalid identifier format: $identifier");
        echo json_encode(['success' => false, 'message' => $isEmail ? 'Incorrect email' : 'Incorrect username']);
        exit;
    }

    // Verify user
    try {
        $verification = verifyUser($pdo, $identifier, $password, $isEmail);
        if (!$verification['success']) {
            error_log("loginphp.php: Verification failed - " . $verification['message']);
            echo json_encode($verification);
            exit;
        }
        $user = $verification['user'];
    } catch (PDOException $e) {
        error_log("loginphp.php: User verification error - " . $e->getMessage() . " | Code: " . $e->getCode());
        echo json_encode(['success' => false, 'message' => 'Database error: User verification failed']);
        exit;
    }

    $specialUsers = [
        'email' => ['techknowdgeteam@gmail.com', 'techknowdge12@gmail.com', 'taiwothrone06@gmail.com', 'kennyking8128@gmail.com'],
        'username' => ['techknowdge', 'taiwothrone', 'iamkennyking']
    ];

    // Update user_rank
    try {
        $user_rank = in_array($user['email'], $specialUsers['email']) || in_array($user['username'], $specialUsers['username']) ? 'unique' : 'regular';
        $updateRankQuery = "UPDATE users SET user_rank = :user_rank WHERE id = :user_id";
        $rankStmt = $pdo->prepare($updateRankQuery);
        $rankStmt->execute([':user_rank' => $user_rank, ':user_id' => $user['id']]);
        error_log("loginphp.php: Updated user_rank to $user_rank for user ID: {$user['id']}");
    } catch (PDOException $e) {
        error_log("loginphp.php: Update user_rank error - " . $e->getMessage() . " | Code: " . $e->getCode());
        echo json_encode(['success' => false, 'message' => 'Database error: Failed to update user rank']);
        exit;
    }

    // Get IP address
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $forwarded_for = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? null;
    $client_ip = $_SERVER['HTTP_CLIENT_IP'] ?? null;
    if ($client_ip && filter_var($client_ip, FILTER_VALIDATE_IP)) {
        $ip_address = $client_ip;
    } elseif ($forwarded_for) {
        $ip_list = array_map('trim', explode(',', $forwarded_for));
        foreach ($ip_list as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                $ip_address = $ip;
                break;
            }
        }
    }
    if ($ip_address === '::1' || $ip_address === '127.0.0.1') {
        $ip_address = 'Localhost';
    } elseif (!filter_var($ip_address, FILTER_VALIDATE_IP)) {
        $ip_address = 'Unknown';
    }
    error_log("loginphp.php: IP address: $ip_address");

    // Parse user agent
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $device_info = parseUserAgent($user_agent, $timezone);
    error_log("loginphp.php: Device info: $device_info");

    // Get recent login timestamp
    try {
        $recentLoginQuery = "SELECT MAX(current_login_timestamp) as recent_login FROM loginhistory WHERE userid = :userid";
        $recentStmt = $pdo->prepare($recentLoginQuery);
        $recentStmt->execute([':userid' => $user['id']]);
        $recentLogin = $recentStmt->fetch(PDO::FETCH_ASSOC);
        $recent_login_timestamp = $recentLogin['recent_login'] ?? null;
    } catch (PDOException $e) {
        error_log("loginphp.php: Recent login query error - " . $e->getMessage() . " | Code: " . $e->getCode());
        echo json_encode(['success' => false, 'message' => 'Database error: Failed to fetch recent login']);
        exit;
    }

    // Insert login history
    try {
        $insertLoginQuery = "
            INSERT INTO loginhistory (userid, current_login_timestamp, recent_login_timestamp, ip_address, device_information)
            VALUES (:userid, :current_login, :recent_login, :ip_address, :device_info)
        ";
        $loginStmt = $pdo->prepare($insertLoginQuery);
        $params = [
            ':userid' => $user['id'],
            ':current_login' => date('Y-m-d H:i:s'),
            ':recent_login' => $recent_login_timestamp,
            ':ip_address' => $ip_address,
            ':device_info' => $device_info
        ];
        $loginStmt->execute($params);
        error_log("loginphp.php: Login history saved for user ID: {$user['id']}");
    } catch (PDOException $e) {
        error_log("loginphp.php: Insert login history error - " . $e->getMessage() . " | Code: " . $e->getCode());
        echo json_encode(['success' => false, 'message' => 'Database error: Failed to save login history']);
        exit;
    }

    // Store user data in session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['email'] = trim($user['email']);
    $_SESSION['username'] = trim($user['username']);
    $_SESSION['user_rank'] = $user_rank;
    $_SESSION['subaccount_id'] = null;
    $_SESSION['last_activity'] = time();
    error_log("loginphp.php: Session set - user_id: {$user['id']}, email: {$user['email']}, username: {$user['username']}, user_rank: $user_rank, subaccount_id: null, last_activity: {$_SESSION['last_activity']}");

    echo json_encode(['success' => true, 'message' => 'Login successful']);
    exit;

} catch (PDOException $e) {
    error_log("loginphp.php: Database error - " . $e->getMessage() . " | Code: " . $e->getCode() . " | File: " . $e->getFile() . " | Line: " . $e->getLine());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
} catch (Exception $e) {
    error_log("loginphp.php: Server error - " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error']);
    exit;
}
?>