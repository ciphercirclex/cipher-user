<?php
// themefetch.php
require_once 'session.php';

// Only process if this is an AJAX POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['browser_theme'])) {
    header('Content-Type: application/json');

    try {
        // Verify user session and timeout
        checkSessionTimeout();
        if (!verifyUserSession()) {
            error_log("themefetch.php: Session verification failed");
            echo json_encode(['success' => false, 'message' => 'Invalid session']);
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $pdo = connectToDatabase();
        error_log("themefetch.php: Connected to database for user_id: $user_id");

        // Get browser's preferred color scheme from POST
        $browser_theme = $_POST['browser_theme'];
        $browser_theme = ($browser_theme === 'dark') ? 'dark' : 'white'; // Sanitize to 'dark' or 'white'

        error_log("themefetch.php: Browser theme detected: $browser_theme for user_id: $user_id");

        // Update theme_mode in the database
        $stmt = $pdo->prepare("UPDATE users SET theme_mode = ? WHERE id = ?");
        $stmt->execute([$browser_theme, $user_id]);
        error_log("themefetch.php: Updated theme_mode to '$browser_theme' for user_id: $user_id");

        // Update session
        $_SESSION['theme_mode'] = $browser_theme;

        // Return JSON response
        echo json_encode(['success' => true, 'theme_mode' => $browser_theme]);
        exit;
    } catch (PDOException $e) {
        error_log("themefetch.php: Database error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
        exit;
    } catch (Exception $e) {
        error_log("themefetch.php: General error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
        exit;
    }
}

// If included in index.php (not a POST request), initialize theme from session or database
if (verifyUserSession()) {
    try {
        $user_id = $_SESSION['user_id'];
        $pdo = connectToDatabase();
        $stmt = $pdo->prepare("SELECT theme_mode FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && !empty($user['theme_mode'])) {
            $_SESSION['theme_mode'] = $user['theme_mode'];
        } else {
            $_SESSION['theme_mode'] = 'white'; // Default if no theme is set
        }
        error_log("themefetch.php: Initialized theme_mode to {$_SESSION['theme_mode']} for user_id: $user_id");
    } catch (PDOException $e) {
        error_log("themefetch.php: Database error during initialization: " . $e->getMessage());
        $_SESSION['theme_mode'] = 'white'; // Fallback to white
    }
}
?>