<?php
// check_login.php
require_once 'usersdb.php';

header('Content-Type: application/json');

try {
    $pdo = connectToDatabase();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $field = isset($_POST['email']) ? 'email' : (isset($_POST['username']) ? 'username' : null);
        $value = trim($_POST[$field] ?? '');

        if (!$field || !$value) {
            error_log("check_login.php: Invalid input - field: $field, value: $value");
            echo json_encode(['error' => 'Invalid input']);
            exit;
        }

        $result = checkDuplicate($pdo, $field, $value);
        error_log("check_login.php: Check for $field '$value' - exists: " . ($result['exists'] ? 'true' : 'false'));
        echo json_encode($result);
        exit;
    } else {
        error_log("check_login.php: Invalid request method: " . $_SERVER['REQUEST_METHOD']);
        echo json_encode(['error' => 'Invalid request method']);
        exit;
    }
} catch (PDOException $e) {
    $errorMessage = "check_login.php: Database error: " . $e->getMessage() . " (Code: " . $e->getCode() . ")";
    error_log($errorMessage);
    if ($e->getCode() == 1044 || $e->getCode() == 1049 || strpos($e->getMessage(), 'Table') !== false) {
        echo json_encode(['exists' => false]);
    } else {
        echo json_encode(['error' => 'Database error', 'details' => $e->getMessage(), 'code' => $e->getCode()]);
    }
    exit;
} catch (Exception $e) {
    error_log("check_login.php: Server error: " . $e->getMessage());
    echo json_encode(['error' => 'Server error', 'details' => $e->getMessage()]);
    exit;
}
?>