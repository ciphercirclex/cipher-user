<?php
// subaccount_loginprocessing.php
ob_start(); // Start output buffering
require_once 'session.php';

// Disable error display, log all errors
ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=UTF-8');

try {
    // Log initial state
    error_log("subaccount_loginprocessing.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
              ", email: " . ($_SESSION['email'] ?? 'unset') . 
              ", username: " . ($_SESSION['username'] ?? 'unset') . 
              ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset'));

    // Verify user session and timeout
    error_log("subaccount_loginprocessing.php: Checking session timeout");
    checkSessionTimeout();
    error_log("subaccount_loginprocessing.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("subaccount_loginprocessing.php: Session verification failed");
        echo json_encode(['success' => false, 'error' => 'Invalid session. Please log in again.']);
        ob_end_flush();
        exit;
    }

    // Initialize PDO connection
    $pdo = connectToDatabase();
    error_log("subaccount_loginprocessing.php: Database connection successful");

    // Check if subaccounts table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'subaccounts'");
    if ($stmt->rowCount() === 0) {
        error_log("subaccount_loginprocessing.php: subaccounts table does not exist");
        echo json_encode(['success' => false, 'error' => 'Server error: Subaccounts table not found']);
        ob_end_flush();
        exit;
    }

    // Log raw POST data for debugging
    error_log("subaccount_loginprocessing.php: Raw POST data: " . json_encode($_POST));

    $subaccount_id = filter_input(INPUT_POST, 'subaccount_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING) ?? '';
    $password = $_POST['password'] ?? '';

    // Check for missing or invalid fields
    $errors = [];
    if ($subaccount_id === false || $subaccount_id === null) {
        $errors[] = "Invalid subaccount_id: " . ($_POST['subaccount_id'] ?? 'null');
    }
    if (empty(trim($username))) {
        $errors[] = "Empty or invalid username: " . ($_POST['username'] ?? 'null');
    }
    if (empty(trim($password))) {
        $errors[] = "Empty password";
    }
    if (!empty($errors)) {
        error_log("subaccount_loginprocessing.php: Validation failed - " . implode(", ", $errors));
        echo json_encode(['success' => false, 'error' => 'All fields are required: ' . implode(", ", $errors)]);
        ob_end_flush();
        exit;
    }

    // Verify subaccount exists, belongs to the user, and matches username
    $stmt = $pdo->prepare("SELECT subaccount_id, username, password_hash, account_name FROM subaccounts WHERE subaccount_id = ? AND user_id = ? AND username = ? AND account_status = 'active'");
    $stmt->execute([$subaccount_id, $_SESSION['user_id'], $username]);
    $subaccount = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$subaccount) {
        error_log("subaccount_loginprocessing.php: Subaccount not found, inactive, or username mismatch - subaccount_id: $subaccount_id, user_id: " . ($_SESSION['user_id'] ?? 'null') . ", username: $username");
        echo json_encode(['success' => false, 'error' => 'Subaccount not found, inactive, or invalid username']);
        ob_end_flush();
        exit;
    }

    // Verify password
    if (!password_verify($password, $subaccount['password_hash'])) {
        error_log("subaccount_loginprocessing.php: Invalid password - subaccount_id: $subaccount_id, username: $username");
        echo json_encode(['success' => false, 'error' => 'Invalid password']);
        ob_end_flush();
        exit;
    }

    // Set session variables
    $_SESSION['subaccount_id'] = $subaccount['subaccount_id'];
    $_SESSION['subaccount_username'] = $subaccount['username'];
    $_SESSION['active_subaccount'] = $subaccount['account_name'];

    $response = ['success' => true, 'message' => 'Logged in successfully'];
    error_log("subaccount_loginprocessing.php: Success - Logged in subaccount_id: $subaccount_id, username: $username, response: " . json_encode($response));
    echo json_encode($response);
    ob_end_flush();
    exit;

} catch (PDOException $e) {
    error_log("subaccount_loginprocessing.php: Database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error: Please try again']);
    ob_end_flush();
    exit;
} catch (Exception $e) {
    error_log("subaccount_loginprocessing.php: Unexpected error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'An unexpected error occurred']);
    ob_end_flush();
    exit;
}
?>