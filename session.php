<?php
// session.php
require_once 'usersdb.php';

// Prevent function redeclaration
if (!function_exists('verifyUserSession')) {
    function verifyUserSession() {
        // Log session state
        error_log("session.php: Session state - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
                  ", email: " . ($_SESSION['email'] ?? 'unset') . 
                  ", username: " . ($_SESSION['username'] ?? 'unset') . 
                  ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset') . 
                  ", active_subaccount: " . ($_SESSION['active_subaccount'] ?? 'unset'));

        // Check essential session variables
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['email']) || !isset($_SESSION['username'])) {
            error_log("session.php: Missing session variables");
            //$_SESSION['error'] = 'Please log in to access the dashboard';
            header('Location: errorlog.php'); // Redirect to errorlog.php for debugging
            exit;
        }

        try {
            // Connect to the database
            error_log("session.php: Attempting database connection");
            $pdo = connectToDatabase();
            error_log("session.php: Database connection successful");

            // Verify user exists
            $query = "SELECT id, email, username, account_status FROM users WHERE id = :user_id";
            $stmt = $pdo->prepare($query);
            $stmt->execute([':user_id' => $_SESSION['user_id']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || trim($user['email']) !== trim($_SESSION['email']) || trim($user['username']) !== trim($_SESSION['username'])) {
                error_log("session.php: User verification failed - user_id: {$_SESSION['user_id']}, " .
                          "db_email: " . ($user['email'] ?? 'not found') . ", session_email: {$_SESSION['email']}, " .
                          "db_username: " . ($user['username'] ?? 'not found') . ", session_username: {$_SESSION['username']}");
                $_SESSION['error'] = 'Invalid session or user not found';
                header('Location: errorlog.php'); // Redirect to errorlog.php for debugging
                exit;
            }

            // Check account status
            if ($user['account_status'] === 'suspended') {
                error_log("session.php: Account suspended for user ID: {$_SESSION['user_id']}");
                $_SESSION['error'] = 'Your account has been suspended';
                header('Location: errorlog.php'); // Redirect to errorlog.php for debugging
                exit;
            } elseif ($user['account_status'] === 'disabled') {
                error_log("session.php: Account disabled for user ID: {$_SESSION['user_id']}");
                $_SESSION['error'] = 'Your account has been disabled';
                header('Location: errorlog.php'); // Redirect to errorlog.php for debugging
                exit;
            }

            // Validate subaccount_id if set
            if (isset($_SESSION['subaccount_id'])) {
                $stmt = $pdo->prepare("SELECT subaccount_id FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
                $stmt->execute([$_SESSION['subaccount_id'], $_SESSION['user_id']]);
                if ($stmt->rowCount() === 0) {
                    error_log("session.php: Invalid subaccount_id: {$_SESSION['subaccount_id']} for user_id: {$_SESSION['user_id']}");
                    $_SESSION['error'] = 'Invalid sub-account session';
                    header('Location: errorlog.php'); // Redirect to errorlog.php for debugging
                    exit;
                }
            }

            // Update last activity
            $_SESSION['last_activity'] = time();
            error_log("session.php: Session verified - user_id: {$_SESSION['user_id']}, email: {$_SESSION['email']}, username: {$_SESSION['username']}, subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'none') . ", active_subaccount: " . ($_SESSION['active_subaccount'] ?? 'none') . ", account_status: {$user['account_status']}");

            return true;
        } catch (PDOException $e) {
            error_log("session.php: Database error - " . $e->getMessage());
            $_SESSION['error'] = 'Database connection error: ' . $e->getMessage();
            header('Location: errorlog.php'); // Redirect to errorlog.php for debugging
            exit;
        }
    }
}

if (!function_exists('checkSessionTimeout')) {
    function checkSessionTimeout() {
        // Session timeout check disabled to prevent automatic expiration
        // $timeout_duration = 1800; // 30 minutes
        // if (!isset($_SESSION['last_activity']) || (time() - $_SESSION['last_activity']) > $timeout_duration) {
        //     error_log("session.php: Session timed out - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
        //               ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset') . 
        //               ", active_subaccount: " . ($_SESSION['active_subaccount'] ?? 'unset') . 
        //               ", last_activity: " . ($_SESSION['last_activity'] ?? 'unset'));
        //     $_SESSION['error'] = 'Session expired. Please log in again.';
        //     header('Location: errorlog.php'); // Redirect to errorlog.php for debugging
        //     exit;
        // }
        // error_log("session.php: Session timeout check passed - last_activity: {$_SESSION['last_activity']}");
    }
}

// Run verification
checkSessionTimeout();
verifyUserSession();
?>