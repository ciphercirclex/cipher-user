<?php
// userprogrammes_statusrules.php
// Assumes session and user_id are verified by index.php
// Assumes $pdo is passed from index.php or included via a database connection file

require_once 'session.php'; // Ensure session is started (if not already included in index.php)

// Log initial state
error_log("userprogrammes_statusrules.php: Processing for user_id: {$_SESSION['user_id']}, subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'null'));

try {
    // Verify table existence (retained for robustness)
    $stmt = $pdo->query("SHOW TABLES LIKE 'user_programmes'");
    if ($stmt->rowCount() === 0) {
        error_log("userprogrammes_statusrules.php: user_programmes table does not exist");
        return [
            'success' => true,
            'disabled_or_suspended_programmes' => []
        ];
    }

    // Fetch programmes
    $query = "
        SELECT programme, status, last_violation, last_programme_violated 
        FROM user_programmes 
        WHERE user_id = ? AND subaccount_id " . (isset($_SESSION['subaccount_id']) ? "= ?" : "IS NULL") . " 
        AND LOWER(programme) != 'none'";
    $stmt = $pdo->prepare($query);
    $params = [$_SESSION['user_id']];
    if (isset($_SESSION['subaccount_id'])) {
        $params[] = $_SESSION['subaccount_id'];
    }
    $stmt->execute($params);
    $programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("userprogrammes_statusrules.php: Fetched " . count($programmes) . " programmes: " . json_encode($programmes));

    if (empty($programmes)) {
        error_log("userprogrammes_statusrules.php: No programmes found for user_id: {$_SESSION['user_id']}, subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'null'));
        return [
            'success' => true,
            'disabled_or_suspended_programmes' => []
        ];
    }

    // Process programmes
    $result = [
        'success' => true,
        'disabled_or_suspended_programmes' => []
    ];

    foreach ($programmes as $prog) {
        $programme_name = !empty($prog['programme']) ? ucfirst(strtolower(trim($prog['programme']))) : 'Unknown';
        $status = !empty($prog['status']) ? trim($prog['status']) : 'No interest';
        $last_violation = !empty($prog['last_violation']) ? trim($prog['last_violation']) : 'None';
        $last_programme_violated = !empty($prog['last_programme_violated']) ? trim($prog['last_programme_violated']) : 'None';

        if (in_array($status, ['disabled', 'suspended'])) {
            $result['disabled_or_suspended_programmes'][] = [
                'programme' => $programme_name,
                'status' => $status,
                'last_violation' => $last_violation,
                'last_programme_violated' => $last_programme_violated
            ];
        }
    }

    error_log("userprogrammes_statusrules.php: Found " . count($result['disabled_or_suspended_programmes']) . " disabled or suspended programmes");
    return $result;

} catch (PDOException $e) {
    error_log("userprogrammes_statusrules.php: Database error - " . $e->getMessage() . " | Code: " . $e->getCode() . " | File: " . $e->getFile() . " | Line: " . $e->getLine());
    $_SESSION['error'] = 'Database error during status rules processing: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}
?>