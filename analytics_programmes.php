<?php
// analytics_programmes.php
require_once 'session.php'; // Only include session.php, rely on analytics.php for session validation

// Prevent any output before JSON
ob_start();
header('Content-Type: application/json; charset=UTF-8');

// Enable error reporting for debugging (log only)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Function to get programme icon
function getProgrammeIcon($programme_name) {
    $icons = [
        'Bouncestream' => '⚡',
        'Momentum' => '🚀',
        'Baseflow' => '⚓',
        'Outstream' => '🌠',
        'Marketwave' => '🌊',
        'Counterforce' => '🛡️'
    ];
    return $icons[$programme_name] ?? '🎁';
}

// Function to update programme_roichart_analytics based on programme_daily_roi_report
function updateProgrammeRoiAnalytics($pdo, $user_id, $subaccount_id, $programme) {
    try {
        // Fetch current programme_roichart_analytics and programme_daily_roi_report
        $stmt = $pdo->prepare("
            SELECT programme_roichart_analytics, programme_daily_roi_report 
            FROM user_programmes 
            WHERE user_id = :user_id 
            AND (subaccount_id = :subaccount_id OR :subaccount_id IS NULL)
            AND programme = :programme
        ");
        $stmt->execute([
            ':user_id' => $user_id,
            ':subaccount_id' => $subaccount_id,
            ':programme' => $programme
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            error_log("analytics_programmes.php: No programme found for user_id=$user_id, subaccount_id=$subaccount_id, programme=$programme");
            return null;
        }

        $analytics = $row['programme_roichart_analytics'] ?? 'none';
        $daily_roi_report = $row['programme_daily_roi_report'] ?? 'none';
        error_log("analytics_programmes.php: Raw programme_roichart_analytics for $programme: '$analytics'");
        error_log("analytics_programmes.php: Raw programme_daily_roi_report for $programme: '$daily_roi_report'");

        // If programme_daily_roi_report is 'none' or 'n/a', reset programme_roichart_analytics to 'none'
        if ($daily_roi_report === 'none' || $daily_roi_report === 'n/a' || empty($daily_roi_report)) {
            if ($analytics !== 'none') {
                $stmt = $pdo->prepare("
                    UPDATE user_programmes 
                    SET programme_roichart_analytics = 'none'
                    WHERE user_id = :user_id 
                    AND (subaccount_id = :subaccount_id OR :subaccount_id IS NULL)
                    AND programme = :programme
                ");
                $stmt->execute([
                    ':user_id' => $user_id,
                    ':subaccount_id' => $subaccount_id,
                    ':programme' => $programme
                ]);
                error_log("analytics_programmes.php: Reset programme_roichart_analytics to 'none' for $programme due to 'none' or 'n/a' programme_daily_roi_report");
            }
            return 'none';
        }

        // Parse programme_daily_roi_report (expected format: "july 13-2025 - roi: 12")
        $new_entry = trim($daily_roi_report);
        if (!preg_match('/([a-z]+)\s+(\d{1,2})-(2025)\s*-\s*roi:\s*([+-]?[\d.]+)/i', $new_entry, $matches)) {
            error_log("analytics_programmes.php: Invalid programme_daily_roi_report format for $programme: '$new_entry'");
            return $analytics;
        }

        // Parse existing programme_roichart_analytics
        $existing_entries = [];
        if ($analytics !== 'none' && !empty($analytics)) {
            $entries = array_map('trim', explode(';', $analytics));
            $entries = array_filter($entries);
            foreach ($entries as $entry) {
                if (preg_match('/([a-z]+)\s+(\d{1,2})-(2025)\s*-\s*roi:\s*([+-]?[\d.]+)/i', $entry) ||
                    preg_match('/date:\s*(\d{2}-\d{2}-\d{2}),\s*roi:\s*([+-]?[\d.]+)%/i', $entry)) {
                    $existing_entries[] = $entry;
                } else {
                    error_log("analytics_programmes.php: Discarding invalid analytics entry for $programme: '$entry'");
                }
            }
        }

        // Check for duplicates
        if (in_array($new_entry, $existing_entries)) {
            error_log("analytics_programmes.php: programme_daily_roi_report entry '$new_entry' already exists in programme_roichart_analytics for $programme");
            return $analytics;
        }

        // Append new entry
        $existing_entries[] = $new_entry;
        $new_analytics = implode('; ', $existing_entries);
        if (empty($new_analytics)) {
            $new_analytics = 'none';
        }

        // Update programme_roichart_analytics
        $stmt = $pdo->prepare("
            UPDATE user_programmes 
            SET programme_roichart_analytics = :analytics
            WHERE user_id = :user_id 
            AND (subaccount_id = :subaccount_id OR :subaccount_id IS NULL)
            AND programme = :programme
        ");
        $stmt->execute([
            ':analytics' => $new_analytics,
            ':user_id' => $user_id,
            ':subaccount_id' => $subaccount_id,
            ':programme' => $programme
        ]);
        error_log("analytics_programmes.php: Updated programme_roichart_analytics for user_id=$user_id, subaccount_id=$subaccount_id, programme=$programme to '$new_analytics'");
        return $new_analytics;
    } catch (PDOException $e) {
        error_log("analytics_programmes.php: Error updating programme_roichart_analytics for user_id=$user_id, subaccount_id=$subaccount_id, programme=$programme - " . $e->getMessage());
        return null;
    }
}

try {
    // Clear output buffer
    ob_end_clean();

    // Check session
    if (!isset($_SESSION['user_id'])) {
        error_log("analytics_programmes.php: user_id not set in session");
        http_response_code(401);
        echo json_encode(['error' => 'User not authenticated']);
        exit;
    }

    $method = $_SERVER['REQUEST_METHOD'];
    $pdo = connectToDatabase();
    error_log("analytics_programmes.php: Database connection successful for method $method");

    if ($method === 'GET') {
        // Fetch programmes
        $user_rank = isset($_SESSION['user_rank']) ? $_SESSION['user_rank'] : 'regular';
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
        $where_conditions = [];
        $params = [':user_id' => $_SESSION['user_id']];
        $subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
        if ($subaccount_id !== null) {
            $where_conditions[] = "subaccount_id = :subaccount_id";
            $params[':subaccount_id'] = $subaccount_id;
        } else {
            $where_conditions[] = "subaccount_id IS NULL";
        }

        // Add filter conditions
        switch ($filter) {
            case 'linear_returns':
                $where_conditions[] = "returns_method = 'linear_returns'";
                break;
            case 'compounding':
                $where_conditions[] = "returns_method = 'compounding'";
                break;
            case 'low_leverage':
                $where_conditions[] = "leverage = 'low'";
                break;
            case 'medium_leverage':
                $where_conditions[] = "leverage = 'medium'";
                break;
            case 'high_leverage':
                $where_conditions[] = "leverage = 'high'";
                break;
            case 'ratio_1':
                $where_conditions[] = "category = 'ratio_1'";
                break;
            case 'ratio_3':
                $where_conditions[] = "category = 'ratio_3'";
                break;
            case 'linear_returns_ratio_1':
                $where_conditions[] = "returns_method = 'linear_returns'";
                $where_conditions[] = "category = 'ratio_1'";
                break;
            case 'linear_returns_ratio_3':
                $where_conditions[] = "returns_method = 'linear_returns'";
                $where_conditions[] = "category = 'ratio_3'";
                break;
            case 'compounding_ratio_1':
                $where_conditions[] = "returns_method = 'compounding'";
                $where_conditions[] = "category = 'ratio_1'";
                break;
            case 'compounding_ratio_3':
                $where_conditions[] = "returns_method = 'compounding'";
                $where_conditions[] = "category = 'ratio_3'";
                break;
            case 'low_linear_returns_ratio_1':
                $where_conditions[] = "leverage = 'low'";
                $where_conditions[] = "returns_method = 'linear_returns'";
                $where_conditions[] = "category = 'ratio_1'";
                break;
            case 'low_linear_returns_ratio_3':
                $where_conditions[] = "leverage = 'low'";
                $where_conditions[] = "returns_method = 'linear_returns'";
                $where_conditions[] = "category = 'ratio_3'";
                break;
            case 'medium_linear_returns_ratio_1':
                $where_conditions[] = "leverage = 'medium'";
                $where_conditions[] = "returns_method = 'linear_returns'";
                $where_conditions[] = "category = 'ratio_1'";
                break;
            case 'medium_linear_returns_ratio_3':
                $where_conditions[] = "leverage = 'medium'";
                $where_conditions[] = "returns_method = 'linear_returns'";
                $where_conditions[] = "category = 'ratio_3'";
                break;
            case 'high_linear_returns_ratio_1':
                $where_conditions[] = "leverage = 'high'";
                $where_conditions[] = "returns_method = 'linear_returns'";
                $where_conditions[] = "category = 'ratio_1'";
                break;
            case 'high_linear_returns_ratio_3':
                $where_conditions[] = "leverage = 'high'";
                $where_conditions[] = "returns_method = 'linear_returns'";
                $where_conditions[] = "category = 'ratio_3'";
                break;
            case 'low_compounding_ratio_1':
                $where_conditions[] = "leverage = 'low'";
                $where_conditions[] = "returns_method = 'compounding'";
                $where_conditions[] = "category = 'ratio_1'";
                break;
            case 'low_compounding_ratio_3':
                $where_conditions[] = "leverage = 'low'";
                $where_conditions[] = "returns_method = 'compounding'";
                $where_conditions[] = "category = 'ratio_3'";
                break;
            case 'medium_compounding_ratio_1':
                $where_conditions[] = "leverage = 'medium'";
                $where_conditions[] = "returns_method = 'compounding'";
                $where_conditions[] = "category = 'ratio_1'";
                break;
            case 'medium_compounding_ratio_3':
                $where_conditions[] = "leverage = 'medium'";
                $where_conditions[] = "returns_method = 'compounding'";
                $where_conditions[] = "category = 'ratio_3'";
                break;
            case 'high_compounding_ratio_1':
                $where_conditions[] = "leverage = 'high'";
                $where_conditions[] = "returns_method = 'compounding'";
                $where_conditions[] = "category = 'ratio_1'";
                break;
            case 'high_compounding_ratio_3':
                $where_conditions[] = "leverage = 'high'";
                $where_conditions[] = "returns_method = 'compounding'";
                $where_conditions[] = "category = 'ratio_3'";
                break;
            default:
                // No additional filter for 'all'
                break;
        }

        // Fetch programmes
        $query = "
            SELECT programme, initial_balance, current_balance, returns_method, category, leverage, status, broker_status, broker, programme_roichart_analytics, programme_daily_roi_report
            FROM user_programmes 
            WHERE user_id = :user_id 
            AND status IN ('invited', 'active')
            " . (!empty($where_conditions) ? " AND " . implode(" AND ", $where_conditions) : "");
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Process programmes with verification
        $verified_programmes = [];
        $valid_broker_statuses = ['verified', 'verified_credentials', 'verified_broker_account'];
        foreach ($programmes as $programme) {
            $is_verified = in_array(strtolower($programme['broker_status']), $valid_broker_statuses) &&
                           ($user_rank === 'unique' ? $programme['initial_balance'] >= 19 : $programme['initial_balance'] >= 100);
            $deposit_required = in_array(strtolower($programme['broker_status']), $valid_broker_statuses) &&
                               ($user_rank === 'unique' ? $programme['initial_balance'] < 19 : $programme['initial_balance'] < 100);

            if ($is_verified) {
                // Update programme_roichart_analytics for verified programmes
                $updated_analytics = updateProgrammeRoiAnalytics(
                    $pdo,
                    $_SESSION['user_id'],
                    $subaccount_id,
                    $programme['programme']
                );
                $programme['programme_roichart_analytics'] = $updated_analytics ?? $programme['programme_roichart_analytics'] ?? 'none';
            }

            $verified_programmes[] = [
                'programme' => $programme['programme'],
                'icon' => getProgrammeIcon($programme['programme']),
                'leverage' => $programme['leverage'],
                'category' => $programme['category'],
                'status' => $programme['status'],
                'broker_status' => $programme['broker_status'],
                'broker' => $programme['broker'] ?? 'none',
                'initial_balance' => floatval($programme['initial_balance']),
                'current_balance' => floatval($programme['current_balance']),
                'programme_roichart_analytics' => $programme['programme_roichart_analytics'] ?? 'none',
                'programme_daily_roi_report' => $programme['programme_daily_roi_report'] === 'n/a' ? 'none' : ($programme['programme_daily_roi_report'] ?? 'none'),
                'is_verified' => $is_verified,
                'deposit_required' => $deposit_required
            ];
        }

        error_log("analytics_programmes.php: Successfully fetched " . count($verified_programmes) . " programmes for filter: $filter");
        echo json_encode(['programmes' => $verified_programmes], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;

    } elseif ($method === 'POST') {
        // Update programme_roichart_analytics
        $data = json_decode(file_get_contents('php://input'), true);
        $programme = isset($data['programme']) ? $data['programme'] : null;
        $programme_roichart_analytics = isset($data['programme_roichart_analytics']) ? $data['programme_roichart_analytics'] : null;
        $user_id = $_SESSION['user_id'];
        $subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;

        if (!$programme || !$programme_roichart_analytics) {
            error_log("analytics_programmes.php: Missing programme or programme_roichart_analytics data for POST request");
            throw new Exception('Missing programme or programme_roichart_analytics data');
        }

        // Sanitize inputs
        $programme = htmlspecialchars($programme);
        $programme_roichart_analytics = htmlspecialchars($programme_roichart_analytics);

        // Update programme_roichart_analytics
        $params = [
            ':analytics' => $programme_roichart_analytics,
            ':programme' => $programme,
            ':user_id' => $user_id
        ];
        $query = "
            UPDATE user_programmes 
            SET programme_roichart_analytics = :analytics
            WHERE programme = :programme 
            AND user_id = :user_id
        ";
        if ($subaccount_id !== null) {
            $query .= " AND subaccount_id = :subaccount_id";
            $params[':subaccount_id'] = $subaccount_id;
        } else {
            $query .= " AND subaccount_id IS NULL";
        }

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);

        if ($stmt->rowCount() === 0) {
            error_log("analytics_programmes.php: No rows updated for user_id=$user_id, subaccount_id=$subaccount_id, programme=$programme");
            throw new Exception('No rows updated; programme may not exist for user');
        }

        error_log("analytics_programmes.php: Successfully updated programme_roichart_analytics for user_id=$user_id, subaccount_id=$subaccount_id, programme=$programme to '$programme_roichart_analytics'");
        echo json_encode(['success' => true]);
        exit;

    } else {
        error_log("analytics_programmes.php: Invalid request method: $method");
        throw new Exception('Invalid request method');
    }

} catch (PDOException $e) {
    ob_end_clean();
    error_log("analytics_programmes.php: Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
} catch (Exception $e) {
    ob_end_clean();
    error_log("analytics_programmes.php: General error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}
?>