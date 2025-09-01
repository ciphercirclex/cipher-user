<?php
// dashboardprogramme.php
// Assumes session, user_id, and user_rank are verified and set by index.php
// Assumes $pdo is passed from index.php

// Function to fetch programme status for the current user or sub-account
function getProgrammeStatus($pdo, $user_id, $subaccount_id = null) {
    $valid_programmes = ['Bouncestream', 'Momentum', 'Baseflow', 'Outstream', 'Marketwave', 'Counterforce'];
    $programme_data = [
        'programmes' => [],
        'warnings' => [],
        'has_suspended' => false,
        'total_returns' => 0.00
    ];

    try {
        // Log session info
        error_log("dashboardprogramme.php: Fetching programme status for user_id: $user_id, subaccount_id: " . ($subaccount_id ?? 'null'));

        // Fetch all programmes for the user or sub-account
        $query = "
            SELECT programme, status, broker_status, broker_loginid, returns_method, returns_options, programme_timeframe, category, last_status, last_violation, last_programme_violated, subaccount_id, initial_balance, profit_and_loss, current_balance, broker
            FROM user_programmes 
            WHERE user_id = ? AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?") . " AND programme != 'None'";
        $stmt = $pdo->prepare($query);
        $params = [$user_id];
        if ($subaccount_id !== null) {
            $params[] = $subaccount_id;
        }
        $stmt->execute($params);
        $programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log("dashboardprogramme.php: Fetched " . count($programmes) . " programmes");

        // Define programme order for display
        $programme_order = ['Bouncestream', 'Momentum', 'Baseflow', 'Outstream', 'Marketwave', 'Counterforce'];
        $disabled_warnings = [];
        $suspended_warnings = [];
        $paused_warnings = [];
        $low_balance_warnings = [];
        $interested_unverified_warnings = [];
        $other_warnings = [];

        // Define broker URLs
        $broker_urls = [
            'deriv' => 'https://deriv.com',
            'exness' => 'https://exness.com',
            'assex' => 'https://assexmarket.com',
            'fundednext' => 'https://fundednext.com'
        ];

        // Process all programme statuses
        foreach ($programmes as $prog) {
            $programme_name = ucfirst(strtolower($prog['programme']));
            $status = $prog['status'] ?? 'No interest';
            $broker_status = $prog['broker_status'] ?? null;
            $broker_loginid = $prog['broker_loginid'] ?? 'none';
            $category = $prog['category'] ?? null;
            $last_violation = $prog['last_violation'] ?? 'None';
            $last_programme_violated = $prog['last_programme_violated'] ?? 'None';
            $subaccount_id = $prog['subaccount_id'] ?? null;
            $initial_balance = $prog['initial_balance'] ?? 0;
            $profit_and_loss = $prog['profit_and_loss'] ?? 0;
            $current_balance = $prog['current_balance'] ?? 0;
            $broker = $prog['broker'] ?? 'none';
            $broker_display = $broker !== 'none' ? ucfirst(strtolower($broker)) . " (ID: $broker_loginid)" : 'none';

            if (!in_array($programme_name, $valid_programmes)) {
                continue;
            }

            if ($status === 'disabled') {
                $disabled_warnings[] = [
                    'programme' => $programme_name,
                    'message' => "Your $programme_name program has been disabled",
                    'sub_message' => "See what you can do to restore access",
                    'button_text' => 'View',
                    'button_url' => "disable.php?programme=" . urlencode($programme_name) . ($subaccount_id !== null ? "&subaccount_id=" . urlencode($subaccount_id) : ""),
                    'icon' => 'fa-solid fa-ban'
                ];
            } elseif ($status === 'suspended') {
                $programme_data['has_suspended'] = true;
                $suspended_warnings[] = [
                    'programme' => $programme_name,
                    'message' => "Your programmes streaming have been paused due to violations from $programme_name",
                    'sub_message' => "You have violated our terms and conditions which has halted your programmes streaming",
                    'button_text' => 'Appeal',
                    'button_url' => "appeal.php?programme=" . urlencode($programme_name) . ($subaccount_id !== null ? "&subaccount_id=" . urlencode($subaccount_id) : ""),
                    'icon' => 'fa-solid fa-pause'
                ];
            } elseif ($status === 'paused') {
                $violating_programmes = array_filter($programmes, fn($p) => $p['status'] === 'suspended');
                $violating_names = array_map(fn($p) => ucfirst(strtolower($p['programme'])), $violating_programmes);
                $violating_text = count($violating_names) > 0 ? implode(', ', $violating_names) : ($last_programme_violated !== 'None' ? $last_programme_violated : 'unknown');
                $paused_warnings[] = [
                    'programme' => $programme_name,
                    'message' => "Your $programme_name programme has been paused due to violations",
                    'sub_message' => "Violations from $violating_text programme have caused this pause",
                    'button_text' => null,
                    'button_url' => '',
                    'icon' => 'fa-solid fa-pause'
                ];
            } elseif ($status === 'invited' && in_array($broker_status, ['verified'])) {
                if ($initial_balance <= 0) {
                    $programme_data['programmes'][] = [
                        'name' => $programme_name,
                        'icon' => getProgrammeIcon($programme_name),
                        'category' => $category,
                        'subaccount_id' => $subaccount_id,
                        'pnl' => 0.00,
                        'roi' => 0.00,
                        'initial_balance' => $initial_balance,
                        'broker' => $broker
                    ];
                    $broker_url = $broker_urls[strtolower($broker)] ?? '';
                    $low_balance_warnings[] = [
                        'programme' => $programme_name,
                        'broker' => $broker_display,
                        'message' => "Your $broker_display has an initial balance of $initial_balance USD, which is insufficient to activate your $programme_name programme",
                        'sub_message' => "Deposit funds to activate your programme",
                        'button_text' => null, // No button for low balance warning
                        'button_url' => $broker_url, // URL for the div click
                        'icon' => 'fa-solid fa-exclamation-triangle'
                    ];
                } else {
                    // Calculate ROI: (profit_and_loss / initial_balance) * 100
                    $roi = $initial_balance > 0 ? (($profit_and_loss / $initial_balance) * 100) : 0.00;

                    // Add to total returns (sum of profit_and_loss)
                    $programme_data['total_returns'] += $profit_and_loss;

                    $programme_data['programmes'][] = [
                        'name' => $programme_name,
                        'icon' => getProgrammeIcon($programme_name),
                        'category' => $category,
                        'subaccount_id' => $subaccount_id,
                        'pnl' => $profit_and_loss,
                        'roi' => $roi,
                        'initial_balance' => $initial_balance,
                        'broker' => $broker
                    ];
                }
            } elseif ($status === 'interested' && (!isset($broker_status) || $broker_status === 'unverified' || $broker_status === '')) {
                $interested_unverified_warnings[] = [
                    'programme' => $programme_name,
                    'message' => "You have submitted interest in $programme_name programme, submit and connect your broker account now",
                    'sub_message' => "Connect your broker account now to proceed",
                    'button_text' => 'Submit',
                    'button_url' => "signupbroker.php?programme=" . urlencode($programme_name) . ($subaccount_id !== null ? "&subaccount_id=" . urlencode($subaccount_id) : ""),
                    'icon' => 'fa-solid fa-bell'
                ];
            } elseif ($status === 'declined') {
                $other_warnings[] = [
                    'programme' => $programme_name,
                    'message' => "You are denied access to this $programme_name programme for violation reasons",
                    'sub_message' => "Violated our terms and conditions, see what you did",
                    'button_text' => 'View',
                    'button_url' => "disable.php?programme=" . urlencode($programme_name) . ($subaccount_id !== null ? "&subaccount_id=" . urlencode($subaccount_id) : ""),
                    'icon' => 'fa-solid fa-ban'
                ];
            } elseif ($status === 'interested' && $broker_status === 'credential_submitted') {
                $other_warnings[] = [
                    'programme' => $programme_name,
                    'message' => "Your interest in $programme_name programme has been submitted",
                    'sub_message' => "You will be invited soon if your $broker_display credentials are valid",
                    'button_text' => null,
                    'button_url' => '',
                    'icon' => 'fa-solid fa-hourglass-half'
                ];
            } elseif ($status === 'interested' && in_array($broker_status, ['invalid_credentials', 'invalid_login', 'invalid_password'])) {
                $other_warnings[] = [
                    'programme' => $programme_name,
                    'message' => "Your submitted incorrect details of $broker_display account which pauses your $programme_name streaming",
                    'sub_message' => "Submit and enter correct credentials of your $broker_display to start earning",
                    'button_text' => 'Submit',
                    'button_url' => "signupbroker.php?programme=" . urlencode($programme_name) . ($subaccount_id !== null ? "&subaccount_id=" . urlencode($subaccount_id) : ""),
                    'icon' => 'fa-solid fa-exclamation-triangle'
                ];
            } elseif ($status === 'invited' && in_array($broker_status, ['unverified', '', 'invalid_credentials', 'invalid_login', 'invalid_password'])) {
                $other_warnings[] = [
                    'programme' => $programme_name,
                    'message' => "You have been invited to $programme_name programme but your credentials $broker_display are invalid",
                    'sub_message' => "Connect and provide valid credentials for $broker_display to start earning",
                    'button_text' => 'connect',
                    'button_url' => "signupbroker.php?programme=" . urlencode($programme_name) . ($subaccount_id !== null ? "&subaccount_id=" . urlencode($subaccount_id) : ""),
                    'icon' => 'fa-solid fa-bell'
                ];
            }
        }

        // Sort warnings by programme order
        $sortByOrder = fn($a, $b) => array_search($a['programme'], $programme_order) <=> array_search($b['programme'], $programme_order);
        usort($disabled_warnings, $sortByOrder);
        usort($suspended_warnings, $sortByOrder);
        usort($paused_warnings, $sortByOrder);
        usort($low_balance_warnings, $sortByOrder);
        usort($interested_unverified_warnings, $sortByOrder);
        usort($other_warnings, $sortByOrder);

        // Combine warnings in the specified order
        $programme_data['warnings'] = array_merge(
            $disabled_warnings,
            $suspended_warnings,
            $paused_warnings,
            $low_balance_warnings,
            $interested_unverified_warnings,
            $other_warnings
        );

        // Sort programmes by programme order
        usort($programme_data['programmes'], fn($a, $b) => array_search($a['name'], $programme_order) <=> array_search($b['name'], $programme_order));

        return $programme_data;

    } catch (PDOException $e) {
        error_log("dashboardprogramme.php: Error fetching programme status: " . $e->getMessage());
        $_SESSION['error'] = 'Database error fetching programme status: ' . $e->getMessage();
        header('Location: errorlog.php');
        exit;
    }
}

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
?>