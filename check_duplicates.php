<?php
// check_duplicates.php
require_once 'usersdb.php';

header('Content-Type: application/json');

try {
    // Connect to the database using usersdb.php function
    $pdo = connectToDatabase();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $field = isset($_POST['email']) ? 'email' : (isset($_POST['username']) ? 'username' : null);
        $value = trim($_POST[$field] ?? '');
        $check_status = isset($_POST['check_status']) && $_POST['check_status'] === 'true';

        if (!$field || !$value) {
            error_log("check_duplicates.php: Invalid input - field: $field, value: $value");
            echo json_encode(['error' => 'Invalid input']);
            exit;
        }

        // Query to check for existing value and optionally fetch account status
        if ($check_status && $field === 'email') {
            $query = "SELECT account_status FROM users WHERE email = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$value]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result) {
                echo json_encode([
                    'exists' => true,
                    'status' => $result['account_status']
                ]);
            } else {
                echo json_encode(['exists' => false]);
            }
        } else {
            $query = "SELECT COUNT(*) FROM users WHERE $field = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$value]);
            $count = $stmt->fetchColumn();
            echo json_encode(['exists' => $count > 0]);
        }
        exit;
    } else {
        error_log("check_duplicates.php: Invalid request method: " . $_SERVER['REQUEST_METHOD']);
        echo json_encode(['error' => 'Invalid request method']);
        exit;
    }
} catch (PDOException $e) {
    // Log detailed error
    $errorMessage = "Database error in check_duplicates.php: " . $e->getMessage() . " (Code: " . $e->getCode() . ")";
    error_log($errorMessage);
    // Return user-friendly error message
    echo json_encode(['error' => 'Server error: Unable to check email availability. Please contact the administrator.']);
    exit;
} catch (Exception $e) {
    error_log("General error in check_duplicates.php: " . $e->getMessage());
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
    exit;
}
?>