<?php
// Fetch user details from the users table
try {
    // Fetch main account details
    $stmt = $pdo->prepare("SELECT firstname, lastname, username, user_rank FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $firstname = htmlspecialchars($user['firstname'], ENT_QUOTES, 'UTF-8') ?: 'User';
        $lastname = htmlspecialchars($user['lastname'], ENT_QUOTES, 'UTF-8') ?: '';
        $user_rank = htmlspecialchars($user['user_rank'], ENT_QUOTES, 'UTF-8') ?: 'N/A';

        // Check if a sub-account is active
        if (isset($_SESSION['subaccount_id']) && !empty($_SESSION['subaccount_id'])) {
            // Fetch sub-account details
            $subStmt = $pdo->prepare("SELECT username, account_name FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
            $subStmt->execute([$_SESSION['subaccount_id'], $_SESSION['user_id']]);
            $subaccount = $subStmt->fetch(PDO::FETCH_ASSOC);

            if ($subaccount) {
                // Use sub-account username
                $displayUsername = htmlspecialchars($subaccount['username'], ENT_QUOTES, 'UTF-8') ?: 'Unknown';
            } else {
                // Fallback to main account if sub-account not found
                error_log("profile.php: Sub-account not found for subaccount_id: " . $_SESSION['subaccount_id']);
                $displayUsername = htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?: 'Unknown';
            }
        } else {
            // Main account
            $displayUsername = htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?: 'Unknown';
        }
    } else {
        error_log("profile.php: User not found for user_id: " . $_SESSION['user_id']);
        $_SESSION['error'] = 'User not found.';
        header('Location: login.php');
        exit;
    }
} catch (PDOException $e) {
    error_log("profile.php: Error fetching user details: " . $e->getMessage());
    $_SESSION['error'] = 'Error fetching user details.';
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <!-- Include Bootstrap Icons for menu icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .profile-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            display: flex;
            justify-content: center;
            padding: 20px;
        }
        .profile-header {
            color: #fff;
            padding: 15px;
            border-radius: 10px 10px 0 0;
            width: 100%;
            max-width: 350px;
            position: relative;
        }
        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }
        .profile-info {
            display: flex;
            align-items: center;
        }
        .profile-avatar {
            margin-right: 15px;
        }
        .avatar-icon {
            font-size: 40px;
            background: #f5a623;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .profile-details {
            flex-grow: 1;
        }
        .first-lastname {
            margin: 0;
            font-size: 16px;
            font-weight: 500;
        }
        .username {
            margin: 5px 0 0;
            font-size: 12px;
            color: #ccc;
        }
        .status-badges {
            display: flex;
            gap: 10px;
            margin-top: 5px;
        }
        .badge {
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 10px;
            background: #333;
            color: #fff;
        }
        .badge.non-vip {
            background: #666;
        }
        .badge.main-account {
            background: #666;
        }
        .badge.verified-id {
            background: #28a745;
        }
        .profile-balance {
            background: #222;
            color: #fff;
            padding: 15px;
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            width: 100%;
            max-width: 350px;
        }
        .profile-menu {
            color: #fff;
            padding: 15px;
            border-radius: 0 0 10px 10px;
            width: 100%;
            max-width: 350px;
        }
        .menu-section {
            margin-bottom: 20px;
        }
        .menu-section h3 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #ccc;
        }
        .menu-item {
            display: flex;
            align-items: center;
            background: none;
            border: none;
            color: #fff;
            font-size: 14px;
            padding: 10px;
            width: 100%;
            text-align: left;
            cursor: pointer;
            transition: background 0.2s;
            border-radius: 5px;
        }
        .menu-item i {
            margin-right: 10px;
            font-size: 18px;
        }
        .menu-item:hover {
            background: #333;
        }
    </style>
</head>
<body>
    <div class="profile-modal" style="display: none;">
        <div class="profile-menu">
            <div class="menu-section">
                <div class="profile-header">
                    <button class="close-btn" onclick="toggleProfileModal()">×</button>
                    <div class="profile-info">
                        <div class="profile-avatar">
                            <span class="avatar-icon">👤</span>
                        </div>
                        <div class="profile-details">
                            <p class="first-lastname"><?php echo $firstname . ' ' . $lastname; ?> ✓</p>
                            <p>@<span class="username"><?php echo $displayUsername; ?></span></p>
                            <div class="status-badges">
                                <span class="badge verified-id">Rank: <?php echo $user_rank; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="menu-item"><i class="bi bi-shield"></i> Security</button>
                <button class="menu-item"><i class="bi bi-people"></i> Invite Friends</button>
            </div>
            <div class="menu-section">
                <h3>Customer Support</h3>
                <button class="menu-item"><i class="bi bi-headset"></i> Help Center & Contact Support</button>
                <button class="menu-item"><i class="bi bi-info-circle"></i> About Us</button>
                <button class="menu-item"><i class="bi bi-star"></i> Rate Our App</button>
                <button class="menu-item"><i class="bi bi-chat"></i> Join Our Community</button>
            </div>
        </div>
    </div>

    <script>
        function toggleProfileModal() {
            const modal = document.querySelector('.profile-modal');
            if (modal.style.display === 'flex') {
                modal.style.display = 'none';
            } else {
                modal.style.display = 'flex';
            }
        }
    </script>
</body>
</html>