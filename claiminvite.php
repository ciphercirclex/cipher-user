<?php
// claiminvite.php
require_once 'session.php';

// Log initial state
error_log("claiminvite.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset') . 
          ", user_rank: " . ($_SESSION['user_rank'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("claiminvite.php: Checking session timeout");
    checkSessionTimeout();
    error_log("claiminvite.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("claiminvite.php: Session verification failed");
        $_SESSION['error'] = $_SESSION['error'] ?? 'Invalid session. Please log in again.';
        header('Location: errorlog.php');
        exit;
    }
} catch (Exception $e) {
    error_log("claiminvite.php: Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Get user_id, username, and programme-related session variables
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
$user_rank = $_SESSION['user_rank'] ?? 'regular';
error_log("claiminvite.php: Session variables - user_id: $user_id, username: $username, subaccount_id: " . ($subaccount_id ?? 'null') . ", user_rank: $user_rank");

// Connect to database to fetch user details
try {
    error_log("claiminvite.php: Attempting database connection");
    $pdo = connectToDatabase();
    error_log("claiminvite.php: Database connection successful");

    // Verify user exists
    $stmt = $pdo->prepare("SELECT id, username, email, account_status FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log("claiminvite.php: User not found for user_id: $user_id");
        $_SESSION['error'] = 'User not found';
        header('Location: errorlog.php');
        exit;
    }

    // Verify username and email match session
    if (trim($user['username']) !== trim($username) || trim($user['email']) !== trim($_SESSION['email'])) {
        error_log("claiminvite.php: Session mismatch - db_username: {$user['username']}, session_username: $username, db_email: {$user['email']}, session_email: {$_SESSION['email']}");
        $_SESSION['error'] = 'Invalid session data';
        header('Location: errorlog.php');
        exit;
    }

    // Check account status
    if ($user['account_status'] === 'suspended') {
        error_log("claiminvite.php: Account suspended for user_id: $user_id");
        $_SESSION['error'] = 'Your account is suspended.';
        header('Location: appeal.php');
        exit;
    } elseif ($user['account_status'] === 'disabled') {
        error_log("claiminvite.php: Account disabled for user_id: $user_id");
        $_SESSION['error'] = 'Your account is disabled.';
        header('Location: login.php');
        exit;
    }

    // Verify subaccount_id if set
    if ($subaccount_id) {
        error_log("claiminvite.php: Verifying subaccount_id: $subaccount_id for user_id: $user_id");
        $stmt = $pdo->prepare("SELECT subaccount_id FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$subaccount_id, $user_id]);
        if ($stmt->rowCount() === 0) {
            error_log("claiminvite.php: Invalid subaccount_id: $subaccount_id for user_id: $user_id");
            $_SESSION['error'] = 'Invalid sub-account session';
            header('Location: errorlog.php');
            exit;
        }
        error_log("claiminvite.php: Subaccount verification successful for subaccount_id: $subaccount_id");
    } else {
        error_log("claiminvite.php: No subaccount_id set in session");
    }

} catch (PDOException $e) {
    error_log("claiminvite.php: Database error: " . $e->getMessage());
    $_SESSION['error'] = 'Database connection error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Check if user_programmes table exists
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'user_programmes'");
    if ($stmt->rowCount() === 0) {
        error_log("claiminvite.php: user_programmes table does not exist");
        $_SESSION['error'] = 'Server error: Required database table is missing.';
        header('Location: errorlog.php');
        exit;
    }
} catch (PDOException $e) {
    error_log("claiminvite.php: Error checking user_programmes table: " . $e->getMessage());
    $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Check and update programme statuses on page load
$disabled_or_suspended_programmes = [];
try {
    $subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
    $valid_programmes = ['Bouncestream', 'Momentum', 'Outstream', 'Baseflow', 'Marketwave', 'Counterforce'];
    $query = "
        SELECT programme, status, last_status, last_violation, last_programme_violated, broker_status 
        FROM user_programmes 
        WHERE user_id = :user_id AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= :subaccount_id") . " AND status IN ('disabled', 'suspended')";
    $stmt = $pdo->prepare($query);
    $params = [':user_id' => $_SESSION['user_id']];
    if ($subaccount_id !== null) {
        $params[':subaccount_id'] = $subaccount_id;
    }
    $stmt->execute($params);
    $disabled_or_suspended = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $disabled_or_suspended_programmes = array_column($disabled_or_suspended, 'programme');

    if (!empty($disabled_or_suspended_programmes)) {
        // If any programme is disabled or suspended, set other programmes to paused if status is 'invited' and broker_status is 'verified'
        $other_programmes = array_diff($valid_programmes, $disabled_or_suspended_programmes);
        
        if (!empty($other_programmes)) {
            $placeholders = implode(',', array_fill(0, count($other_programmes), '?'));
            $query = "
                UPDATE user_programmes 
                SET status = 'paused', last_status = status 
                WHERE user_id = :user_id 
                AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= :subaccount_id") . " 
                AND programme IN ($placeholders) 
                AND status = 'invited' 
                AND broker_status = 'verified'";
            $stmt = $pdo->prepare($query);
            $params = [':user_id' => $_SESSION['user_id']];
            if ($subaccount_id !== null) {
                $params[':subaccount_id'] = $subaccount_id;
            }
            $stmt->execute(array_merge($params, $other_programmes));
            error_log("claiminvite.php: Set programmes " . implode(', ', $other_programmes) . " to paused for user_id: {$_SESSION['user_id']}" . ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : ""));
        }

        // Check paused programmes and reset those with last_status != 'invited' or broker_status != 'verified'
        $query = "
            SELECT programme, last_status, broker_status 
            FROM user_programmes 
            WHERE user_id = :user_id 
            AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= :subaccount_id") . " 
            AND status = 'paused'";
        $stmt = $pdo->prepare($query);
        $params = [':user_id' => $_SESSION['user_id']];
        if ($subaccount_id !== null) {
            $params[':subaccount_id'] = $subaccount_id;
        }
        $stmt->execute($params);
        $paused_programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($paused_programmes as $programme) {
            if ($programme['last_status'] !== 'invited' || $programme['broker_status'] !== 'verified') {
                if ($programme['last_status'] !== null) {
                    $query = "
                        UPDATE user_programmes 
                        SET status = :last_status, last_status = NULL 
                        WHERE user_id = :user_id 
                        AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= :subaccount_id") . " 
                        AND programme = :programme";
                    $stmt = $pdo->prepare($query);
                    $params = [
                        ':last_status' => $programme['last_status'],
                        ':user_id' => $_SESSION['user_id'],
                        ':programme' => $programme['programme']
                    ];
                    if ($subaccount_id !== null) {
                        $params[':subaccount_id'] = $subaccount_id;
                    }
                    $stmt->execute($params);
                    error_log("claiminvite.php: Reset programme {$programme['programme']} status to {$programme['last_status']} for user_id: {$_SESSION['user_id']}" . ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : ""));
                }
            }
        }
    } else {
        // If no programmes are disabled or suspended, reset paused programmes based on broker_status and last_status
        $query = "
            SELECT programme, broker_status, last_status 
            FROM user_programmes 
            WHERE user_id = :user_id 
            AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= :subaccount_id") . " 
            AND status = 'paused'";
        $stmt = $pdo->prepare($query);
        $params = [':user_id' => $_SESSION['user_id']];
        if ($subaccount_id !== null) {
            $params[':subaccount_id'] = $subaccount_id;
        }
        $stmt->execute($params);
        $paused_programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($paused_programmes as $programme) {
            $new_status = null;
            if ($programme['broker_status'] === 'verified') {
                $new_status = ($programme['last_status'] === 'invited' || $programme['last_status'] === null) ? 'invited' : $programme['last_status'];
            } elseif (in_array($programme['broker_status'], [null, 'unverified', 'invalid_credentials', 'invalid_login', 'invalid_password', 'credential_submitted'])) {
                $new_status = ($programme['last_status'] === null) ? 'interested' : $programme['last_status'];
            }

            if ($new_status) {
                $query = "
                    UPDATE user_programmes 
                    SET status = :new_status, last_status = NULL 
                    WHERE user_id = :user_id 
                    AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= :subaccount_id") . " 
                    AND programme = :programme";
                $stmt = $pdo->prepare($query);
                $params = [
                    ':new_status' => $new_status,
                    ':user_id' => $_SESSION['user_id'],
                    ':programme' => $programme['programme']
                ];
                if ($subaccount_id !== null) {
                    $params[':subaccount_id'] = $subaccount_id;
                }
                $stmt->execute($params);
                error_log("claiminvite.php: Reset programme {$programme['programme']} status to $new_status for user_id: {$_SESSION['user_id']}" . ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : ""));
            }
        }
    }
} catch (PDOException $e) {
    error_log("claiminvite.php: Error updating programme statuses: " . $e->getMessage());
    $_SESSION['error'] = 'Database error while updating programme statuses.';
    header('Location: errorlog.php');
    exit;
}

// Fetch programme data for the user or sub-account
try {
    $subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
    $query = "
        SELECT programme, leverage, category, status, last_status, last_violation, last_programme_violated, 
               broker_status, broker, broker_server, broker_loginid, created_at, initial_balance
        FROM user_programmes 
        WHERE user_id = ? AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
    $stmt = $pdo->prepare($query);
    $params = [$user_id];
    if ($subaccount_id !== null) {
        $params[] = $subaccount_id;
    }
    $stmt->execute($params);
    $user_programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Log interested programmes
    $interested_programmes = array_column(
        array_filter($user_programmes, fn($row) => $row['status'] === 'interested'),
        'programme'
    );
    error_log("claiminvite.php: Programmes for user_id $user_id" . ($subaccount_id !== null ? ", subaccount_id $subaccount_id" : "") . ": " . (empty($user_programmes) ? 'None' : json_encode($user_programmes)));
} catch (PDOException $e) {
    error_log("claiminvite.php: Error fetching user_programmes: " . $e->getMessage());
    $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    header('Location: errorlog.php');
    exit;
}

// Handle form submission for all buttons
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['programme']) && isset($_POST['action'])) {
    $programme = trim($_POST['programme']);
    $action = trim($_POST['action']);
    $subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
    error_log("claiminvite.php: Form submitted with programme: $programme, action: $action, user_id: $user_id" . ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : ""));

    // Validate programme name
    $valid_programmes = ['Bouncestream', 'Momentum', 'Outstream', 'Baseflow', 'Marketwave', 'Counterforce'];
    if (!in_array($programme, $valid_programmes)) {
        error_log("claiminvite.php: Invalid programme name: $programme");
        $_SESSION['error'] = 'Invalid programme selected.';
        header('Location: errorlog.php');
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Verify user_id exists
        $stmt = $pdo->prepare("SELECT id, username FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            error_log("claiminvite.php: User ID $user_id not found in users table during form submission");
            throw new PDOException("User ID not found in users table");
        }

        // Fetch subaccount details if subaccount_id is set
        $account_username = $user['username'];
        $account_type = 'main_account';
        if ($subaccount_id !== null) {
            $stmt = $pdo->prepare("SELECT username FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
            $stmt->execute([$subaccount_id, $user_id]);
            $subaccount = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$subaccount) {
                error_log("claiminvite.php: Subaccount ID $subaccount_id not found for user_id: $user_id");
                throw new PDOException("Invalid subaccount ID");
            }
            $account_username = $subaccount['username'];
            $account_type = 'subaccount';
            error_log("claiminvite.php: Subaccount details - account_username: $account_username, account_type: $account_type");
        } else {
            error_log("claiminvite.php: Main account details - account_username: $account_username, account_type: $account_type");
        }

        // Handle actions
        if (in_array($action, ['interested', 'resubmit'])) {
            // Check existing programme status
            $query = "
                SELECT status, broker_status, last_status 
                FROM user_programmes 
                WHERE user_id = ? AND programme = ? 
                AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
            $stmt = $pdo->prepare($query);
            $params = [$user_id, $programme];
            if ($subaccount_id !== null) {
                $params[] = $subaccount_id;
            }
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) {
                // Insert new interest with account details
                $query = "
                    INSERT INTO user_programmes (
                        user_id, subaccount_id, programme, status, broker_status, 
                        last_status, last_violation, last_programme_violated, 
                        account_username, account_type
                    ) 
                    VALUES (
                        ?, ?, ?, 'interested', 'unverified', 
                        NULL, NULL, NULL, ?, ?
                    )";
                $stmt = $pdo->prepare($query);
                $params = [
                    $user_id,
                    $subaccount_id,
                    $programme,
                    $account_username,
                    $account_type
                ];
                $stmt->execute($params);
                error_log("claiminvite.php: Interest inserted for user_id: $user_id" . 
                          ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : "") . 
                          ", programme: $programme, action: $action, account_username: $account_username, account_type: $account_type");
            } else {
                // Update status to 'interested' and broker_status to 'unverified'
                $query = "
                    UPDATE user_programmes 
                    SET status = 'interested', 
                        broker_status = 'unverified', 
                        last_status = ?, 
                        last_violation = NULL, 
                        last_programme_violated = NULL, 
                        account_username = ?, 
                        account_type = ?
                    WHERE user_id = ? 
                    AND programme = ? 
                    AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
                $stmt = $pdo->prepare($query);
                $params = [
                    $result['status'],
                    $account_username,
                    $account_type,
                    $user_id,
                    $programme
                ];
                if ($subaccount_id !== null) {
                    $params[] = $subaccount_id;
                }
                $stmt->execute($params);
                error_log("claiminvite.php: Interest updated for user_id: $user_id" . 
                          ($subaccount_id !== null ? ", subaccount_id: $subaccount_id" : "") . 
                          ", programme: $programme, action: $action, account_username: $account_username, account_type: $account_type");
            }

            // If action is 'interested' and broker_status is null or unverified, redirect to signupbroker.php
            if ($action === 'interested') {
                $broker_status = $result['broker_status'] ?? 'unverified';
                if (in_array($broker_status, [null, 'unverified'])) {
                    $pdo->commit();
                    header('Location: signupbroker.php?programme=' . urlencode($programme) . '&success=interest_submitted&action=' . urlencode($action));
                    exit;
                }
            }
        } elseif ($action === 'link-broker') {
            // Redirect to signupbroker.php for link-broker action
            $pdo->commit();
            header('Location: signupbroker.php?programme=' . urlencode($programme) . '&success=link_broker&action=' . urlencode($action));
            exit;
        } elseif ($action === 'appeal') {
            // Redirect to appeal page
            $pdo->commit();
            header('Location: appealsuspension.php?programme=' . urlencode($programme));
            exit;
        } elseif ($action === 'view-analytics') {
            // Redirect to analytics page
            $pdo->commit();
            header('Location: analytics.php');
            exit;
        } elseif ($action === 'make-deposit') {
            // Redirect to deposit page or broker URL
            $pdo->commit();
            $query = "
                SELECT broker 
                FROM user_programmes 
                WHERE user_id = ? AND programme = ? 
                AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?");
            $stmt = $pdo->prepare($query);
            $params = [$user_id, $programme];
            if ($subaccount_id !== null) {
                $params[] = $subaccount_id;
            }
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $broker = $result['broker'] ?? 'none';
            $broker_urls = [
                'exness' => 'https://www.exness.com',
                'assex' => 'https://www.assex.com',
                'deriv' => 'https://www.deriv.com',
                'fundednext' => 'https://www.fundednext.com'
            ];
            $deposit_url = isset($broker_urls[strtolower($broker)]) ? $broker_urls[strtolower($broker)] : 'deposit.php?programme=' . urlencode($programme) . ($subaccount_id !== null ? '&subaccount_id=' . urlencode($subaccount_id) : '');
            header('Location: ' . $deposit_url);
            exit;
        } else {
            error_log("claiminvite.php: Invalid action: $action");
            throw new PDOException("Invalid action specified");
        }

        $pdo->commit();
        header('Location: claiminvite.php?success=interest_submitted&action=' . urlencode($action));
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("claiminvite.php: Error processing action: " . $e->getMessage());
        $_SESSION['error'] = 'Failed to process action: ' . $e->getMessage();
        header('Location: errorlog.php');
        exit;
    }
}

$error_message = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') : '';
unset($_SESSION['error']);
error_log("claiminvite.php: Session error: " . ($error_message ?: 'none'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Programmes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <?php include_once 'claiminvitestyle.php'; ?>
</head>
<body>
    <div class="main-container">
        <?php include_once 'sidebar.php'; ?>
        <div class="container">
            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <div class="header">
                <button class="back-btn"><i class="fa-solid fa-arrow-left fa-claim-arrow-left"></i></button>
                <span class="title">Programmes</span>
                <div class="profile-icon">📊</div>
            </div>
            <div class="programme-container">
                <div class="programme-div">
                    <div class="program-name-icon">
                        <p class="program-name"><span class="program-icon"><i class="fa-solid fa-bolt"></i></span><span class="program-title">Bouncestream</span></p>
                        <p class="program-icon"><button class="program-btn" data-program="Bouncestream"><i class="fa-solid fa-chevron-right"></i></button></p>
                    </div>
                    <div class="programme-stat">
                        <p>Power your portfolio with Bouncestream's surge</p>
                    </div>
                </div>
                <div class="programme-div">
                    <div class="program-name-icon">
                        <p class="program-name"><span class="program-icon"><i class="fa-solid fa-rocket"></i></span><span class="program-title">Momentum</span></p>
                        <p class="program-icon"><button class="program-btn" data-program="Momentum"><i class="fa-solid fa-chevron-right"></i></button></p>
                    </div>
                    <div class="programme-stat">
                        <p>Ride the Trend, Reap the Rewards!</p>
                    </div>
                </div>
                <div class="programme-div">
                    <div class="program-name-icon">
                        <p class="program-name"><span class="program-icon"><i class="fa-solid fa-stream"></i></span><span class="program-title">Outstream</span></p>
                        <p class="program-icon"><button class="program-btn" data-program="Outstream"><i class="fa-solid fa-chevron-right"></i></button></p>
                    </div>
                    <div class="programme-stat">
                        <p>Navigate markets Jasper’s steady flow</p>
                    </div>
                </div>
                <div class="programme-div">
                    <div class="program-name-icon">
                        <p class="program-name"><span class="program-icon"><i class="fa-solid fa-anchor"></i></span><span class="program-title">Baseflow</span></p>
                        <p class="program-icon"><button class="program-btn" data-program="Baseflow"><i class="fa-solid fa-chevron-right"></i></button></p>
                    </div>
                    <div class="programme-stat">
                        <p>Your anchor for profitable market moves</p>
                    </div>
                </div>
                <div class="programme-div">
                    <div class="program-name-icon">
                        <p class="program-name"><span class="program-icon"><i class="fa-solid fa-wave-square"></i></span><span class="program-title">Marketwave</span></p>
                        <p class="program-icon"><button class="program-btn" data-program="Marketwave"><i class="fa-solid fa-chevron-right"></i></button></p>
                    </div>
                    <div class="programme-stat">
                        <p>Turn Dips into high potential returns</p>
                    </div>
                </div>
                <div class="programme-div">
                    <div class="program-name-icon">
                        <p class="program-name"><span class="program-icon"><i class="fa-solid fa-shield-halved"></i></span><span class="program-title">Counterforce</span></p>
                        <p class="program-icon"><button class="program-btn" data-program="Counterforce"><i class="fa-solid fa-chevron-right"></i></button></p>
                    </div>
                    <div class="programme-stat">
                        <p>Enduring market volatility or manipulation to remain viable</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container2">
            <div class="header">
                <button class="back-btn"><i class="fa-solid fa-arrow-left"></i></button>
                <span class="title"></span>
                <div class="profile-icon"><i class="fa-solid fa-bolt"></i></div>
            </div>
            <div class="content">
                <div class="disabled-message" style="display: none;">
                    <h2></h2>
                </div>
                <div class="programme-details">
                    <div class="section">
                        <h2>What's its Offer</h2>
                        <div class="section-item"><i class="fa-solid fa-play"></i><p></p></div>
                        <div class="section-item"><i class="fa-solid fa-gauge-high"></i><p></p></div>
                        <div class="section-item"><i class="fa-solid fa-table"></i><p></p></div>
                        <div class="section-item"><i class="fa-solid fa-chart-bar"></i><p></p></div>
                    </div>
                    <div class="section">
                        <h2>What's the Deal</h2>
                        <div class="section-item"><i class="fa-solid fa-money-bill"></i><p></p></div>
                        <div class="section-item"><i class="fa-solid fa-chart-line"></i><p></p></div>
                        <div class="section-item"><i class="fa-solid fa-eye"></i><p></p></div>
                        <div class="section-item"><i class="fa-solid fa-handshake"></i><p></p></div>
                    </div>
                    <form id="interest-form" method="POST">
                        <input type="hidden" name="programme" id="programme-input">
                        <input type="hidden" name="action" id="action-input">
                        <button type="submit" class="im-interested-btn">I'm Interested</button>
                    </form>
                </div>
                <div class="footer-note"></div>
            </div>
        </div>
    </div>
    <script>
        // Pass user_rank, disabled or suspended programmes, and user programmes to JavaScript
        const userRank = <?php echo json_encode($_SESSION['user_rank'] ?? 'regular'); ?>;
        const disabledOrSuspendedProgrammes = <?php echo json_encode($disabled_or_suspended_programmes); ?>;
        const userProgrammes = <?php echo json_encode($user_programmes); ?>;
    </script>
    <?php include_once 'showalert.php'; ?>
    <?php include_once 'claiminvitejs.php'; ?>
</body>
</html>