<?php
// togglemode.php
require_once 'session.php';

header('Content-Type: application/json');

try {
    // Verify user session and timeout
    checkSessionTimeout();
    if (!verifyUserSession()) {
        error_log("togglemode.php: Session verification failed");
        echo json_encode(['success' => false, 'message' => 'Invalid session']);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $pdo = connectToDatabase();
    error_log("togglemode.php: Connected to database for user_id: $user_id");

    // Get current theme_mode
    $stmt = $pdo->prepare("SELECT theme_mode FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log("togglemode.php: User not found for user_id: $user_id");
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }

    $current_mode = $user['theme_mode'];
    error_log("togglemode.php: Current theme_mode for user_id $user_id: " . ($current_mode ?? 'NULL'));

    // Toggle theme_mode
    $new_mode = ($current_mode === 'dark' || $current_mode === null || $current_mode === '' || $current_mode === 'none') ? 'white' : 'dark';

    // Update theme_mode in the database
    $stmt = $pdo->prepare("UPDATE users SET theme_mode = ? WHERE id = ?");
    $stmt->execute([$new_mode, $user_id]);
    error_log("togglemode.php: Updated theme_mode to '$new_mode' for user_id: $user_id");

    // Update session
    $_SESSION['theme_mode'] = $new_mode;

    // Return JSON response and redirect to menu.php with success message
    $success_message = $new_mode === 'dark' ? 'Dark theme enabled' : 'Light theme enabled';
    echo json_encode(['success' => true, 'theme_mode' => $new_mode, 'redirect' => 'menu.php?success=theme_toggled&message=' . urlencode($success_message)]);
} catch (PDOException $e) {
    error_log("togglemode.php: Database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
} catch (Exception $e) {
    error_log("togglemode.php: General error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
}
?>