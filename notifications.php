<?php
// notifications.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_log("notifications.php: Session ID: " . session_id());
error_log("notifications.php: Session user_id: " . ($_SESSION['user_id'] ?? 'Not set') . 
          ", username: " . ($_SESSION['username'] ?? 'Not set') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'Not set') . 
          ", active_subaccount: " . ($_SESSION['active_subaccount'] ?? 'Not set'));

$active_account_name = isset($_SESSION['active_subaccount']) ? $_SESSION['active_subaccount'] : $_SESSION['username'];
if (isset($_SESSION['subaccount_id'])) {
    try {
        $pdo = connectToDatabase();
        $stmt = $pdo->prepare("SELECT username FROM subaccounts WHERE subaccount_id = ? AND user_id = ?");
        $stmt->execute([$_SESSION['subaccount_id'], $_SESSION['user_id']]);
        $subaccount = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($subaccount) {
            $active_account_name = $subaccount['username'];
        } else {
            error_log("notifications.php: Subaccount ID {$_SESSION['subaccount_id']} not found for user_id {$_SESSION['user_id']}");
            $active_account_name = $_SESSION['username'];
            $_SESSION['subaccount_id'] = null;
            $_SESSION['active_subaccount'] = null;
        }
    } catch (PDOException $e) {
        error_log("notifications.php: Error verifying subaccount: " . $e->getMessage());
        $active_account_name = $_SESSION['username'];
        $_SESSION['subaccount_id'] = null;
        $_SESSION['active_subaccount'] = null;
    }
}

function extractSubject($message) {
    // Convert message to lowercase for case-insensitive matching
    $message = strtolower($message);
    
    // Common subjects to look for
    $subjects = [
        'withdrawal' => 'Withdrawal',
        'transferred' => 'Transfer',
        'deposited' => 'Deposit',
        'payment' => 'Payment',
        'refund' => 'Refund',
        'charge' => 'Charge',
        'subscribed' => 'Subscription',
        'broker credentials' => 'Broker Credentials',
        'account' => 'Account Update',
        'profile' => 'Profile Update',
        'password' => 'Password Change',
        'login' => 'Login Activity',
        'verification' => 'Verification',
        'transaction' => 'Transaction'
    ];

    // Try to find the subject in the message
    foreach ($subjects as $key => $value) {
        if (strpos($message, $key) !== false) {
            return $value;
        }
    }

    // If no specific subject found, try to extract the first noun phrase
    $words = explode(' ', trim($message));
    if (!empty($words)) {
        // Capitalize first letter of the first word
        return ucfirst($words[0]);
    }

    return 'Notification';
}

try {
    $pdo = connectToDatabase();
    $subaccount_id = isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : null;
    $query = "
        SELECT notification_messages, time_stamp 
        FROM notifications 
        WHERE user_id = ? AND subaccount_id " . ($subaccount_id === null ? "IS NULL" : "= ?") . " 
        ORDER BY time_stamp DESC";
    $stmt = $pdo->prepare($query);
    $params = [$_SESSION['user_id']];
    if ($subaccount_id !== null) {
        $params[] = $subaccount_id;
    }
    error_log("notifications.php: Executing query with params: " . json_encode($params));
    $stmt->execute($params);
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($notifications as &$notification) {
        $notification['subject'] = extractSubject($notification['notification_messages']);
    }
    error_log("notifications.php: Fetched notifications for user_id {$_SESSION['user_id']}" . 
              ($subaccount_id !== null ? ", subaccount_id $subaccount_id" : "") . 
              ": " . (empty($notifications) ? 'None' : json_encode($notifications)));
} catch (PDOException $e) {
    error_log("notifications.php: Error fetching notifications: " . $e->getMessage());
    $error_message = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    $notifications = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

        :root {
            --notification-overlay-background: #121212;
            --notification-container-background: #1e1e1e;
            --notification-container-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
            --notification-header-border: #37474f;
            --notification-header-background: #1e1e1e;
            --notification-exit-btn-color: #b0c4de;
            --notification-exit-btn-hover-color: #40c4ff;
            --notification-title-color: #b0c4de;
            --notification-div-background: #1e1e1e;
            --notification-div-border: #37474f;
            --notification-div-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
            --notification-div-hover-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
            --notification-title-text-color: #b0c4de;
            --notification-icon-background: #263238;
            --notification-icon-color: #40c4ff;
            --notification-message-color: #b0c4de;
            --notification-timestamp-color: #78909c;
            --notification-timestamp-background: #263238;
            --no-notifications-background: #1e1e1e;
            --no-notifications-color: #78909c;
            --no-notifications-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
            --alert-background: #ef5350;
            --alert-color: #ffffff;
            --alert-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        }

        :root[data-theme="light"] {
            --notification-overlay-background: #f4f6f9;
            --notification-container-background: #ffffff;
            --notification-container-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            --notification-header-border: #e0e4e8;
            --notification-header-background: linear-gradient(135deg, #ffffff, #f9fafb);
            --notification-exit-btn-color: #1c1e21;
            --notification-exit-btn-hover-color: #007bff;
            --notification-title-color: #1c1e21;
            --notification-div-background: #ffffff;
            --notification-div-border: #e0e4e8;
            --notification-div-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
            --notification-div-hover-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
            --notification-title-text-color: #333333;
            --notification-icon-background: #e6f0ff;
            --notification-icon-color: #007bff;
            --notification-message-color: #333333;
            --notification-timestamp-color: #6c757d;
            --notification-timestamp-background: #f1f3f5;
            --no-notifications-background: #ffffff;
            --no-notifications-color: #6c757d;
            --no-notifications-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            --alert-background: #f8d7da;
            --alert-color: #721c24;
            --alert-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .notification-overlay {
            position: fixed;
            top: -100%;
            left: 0;
            width: 100%;
            height: 100vh;
            background: var(--notification-overlay-background);
            z-index: 2000;
            transition: top 0.5s ease-in-out;
            display: none;
        }

        .notification-overlay.active {
            top: 0;
            display: block;
        }

        .notification-container {
            width: 100%;
            height: 100%;
            padding: 5px;
            background: var(--notification-container-background);
            box-shadow: var(--notification-container-shadow);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .notification-content-area {
            padding: 5px;
            overflow-y: auto;
            flex: 1;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .notification-content-area::-webkit-scrollbar {
            width: 0;
            display: none;
        }

        .notification-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--notification-header-border);
            display: flex;
            align-items: center;
            background: var(--notification-header-background);
            position: sticky;
            top: 0;
            z-index: 1001;
        }

        .notification-header .exit-btn {
            font-size: 20px;
            color: var(--notification-exit-btn-color);
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.3s, transform 0.3s;
        }

        .notification-header .exit-btn:hover {
            color: var(--notification-exit-btn-hover-color);
            transform: scale(1.1);
        }

        .notification-header .title {
            font-size: 20px;
            font-weight: 600;
            color: var(--notification-title-color);
            width: 100%;
            display: flex;
            justify-content: center;
            font-family: 'Roboto Mono', monospace;
        }

        .notification-div {
            display: flex;
            flex-direction: column;
            padding: 15px;
            margin: 10px 0;
            background: var(--notification-div-background);
            border-radius: 12px;
            border: 1px solid var(--notification-div-border);
            box-shadow: var(--notification-div-shadow);
            transition: transform 0.2s, box-shadow 0.2s;
            min-height: 100px;
        }

        .notification-div:hover {
            box-shadow: var(--notification-div-hover-shadow);
            transform: scale(1.02);
        }

        .notification-title {
            font-size: 14px;
            font-weight: bold;
            color: var(--notification-title-text-color);
            margin-bottom: 8px;
        }

        .notification-inner {
            display: flex;
            align-items: center;
            width: 100%;
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--notification-icon-background);
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
            color: var(--notification-icon-color);
            font-size: 20px;
            flex-shrink: 0;
        }

        .notification-content {
            flex: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .notification-message {
            font-size: 14px;
            color: var(--notification-message-color);
            line-height: 1.5;
            flex: 1;
            padding-right: 10px;
        }

        

        .notification-timestamp {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            font-size: 12px;
            color: var(--notification-timestamp-color);
            font-weight: 400;
            background: var(--notification-timestamp-background);
            padding: 6px 12px;
            border-radius: 10px;
            line-height: 1.2;
        }

        .notification-timestamp .date {
            font-size: 12px;
        }

        .notification-timestamp .time {
            font-size: 11px;
        }

        .no-notifications {
            text-align: center;
            padding: 40px;
            font-size: 16px;
            color: var(--no-notifications-color);
            background: var(--no-notifications-background);
            border-radius: 12px;
            margin: 20px;
            box-shadow: var(--no-notifications-shadow);
        }

        .alert.alert-danger {
            padding: 12px;
            margin: 15px 20px;
            background: var(--alert-background);
            color: var(--alert-color);
            border: none;
            border-radius: 8px;
            box-shadow: var(--alert-shadow);
        }

        @media screen and (max-width: 600px) {
            .notification-overlay {
                width: 100%;
                display: none;
            }

            .notification-overlay.active {
                display: block;
            }

            .notification-container {
                width: 100%;
            }

            .notification-header {
                width: 100%;
                padding: 10px 15px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 10px;
                z-index: 1001;
            }

            .notification-header .exit-btn {
                display: block;
                font-size: 18px;
                padding: 5px;
            }

            .notification-header .title {
                font-size: 18px;
                flex-grow: 1;
                text-align: center;
            }

            .notification-content-area {
                margin-bottom: 60px;
                max-height: calc(100vh - 120px);
                overflow-y: auto;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            .notification-content-area::-webkit-scrollbar {
                width: 0;
                display: none;
            }

            .notification-div {
                padding: 12px;
                margin: 8px 0;
                min-height: 90px;
            }

            .notification-title {
                font-size: 11px;
                margin-bottom: 6px;
            }

            .notification-inner {
                display: flex;
                align-items: center;
            }

            .notification-icon {
                width: 36px;
                height: 36px;
                font-size: 18px;
            }

            .notification-message {
                font-size: 13px;
            }

            .notification-timestamp {
                font-size: 11px;
                padding: 4px 8px;
            }

            .notification-timestamp .date {
                font-size: 11px;
            }

            .notification-timestamp .time {
                font-size: 10px;
            }
        }

        @media screen and (orientation: landscape) {
            .notification-content {
                position: relative;
            }

            .notification-timestamp {
                position: absolute;
                right: 0;
                top: 50%;
                transform: translateY(-50%);
            }
        }
    </style>
</head>
<body>
    <div class="notification-overlay" id="notificationOverlay" style="display: none;">
        <div class="notification-container">
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <div class="notification-header">
                <button class="exit-btn" onclick="closeNotification()"><i class="fa-solid fa-times"></i></button>
                <span class="title">Notifications</span>
            </div>
            <div class="notification-content-area" id="notificationContentArea">
                <?php if (empty($notifications)): ?>
                    <div class="no-notifications">
                        <p>No notifications available</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($notifications as $notification): ?>
                        <div class="notification-div">
                            <div class="notification-title"><?php echo htmlspecialchars($notification['subject'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="notification-inner">
                                <div class="notification-icon">
                                    <i class="fa-solid fa-bell"></i>
                                </div>
                                <div class="notification-content">
                                    <div class="notification-message">
                                        <p><?php echo htmlspecialchars($notification['notification_messages'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    </div>
                                    <div class="notification-timestamp">
                                        <span class="date"><?php echo date('F j, Y', strtotime($notification['time_stamp'])); ?></span>
                                        <span class="time"><?php echo date('g:ia', strtotime($notification['time_stamp'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const setTheme = () => {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
            };

            setTheme();
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);

            const overlay = document.getElementById('notificationOverlay');
            overlay.style.display = 'none';
        });

        let notificationInterval = null;

        function toggleNotification() {
            const overlay = document.getElementById('notificationOverlay');
            if (!overlay.classList.contains('active')) {
                overlay.style.display = 'block';
                setTimeout(() => {
                    overlay.classList.add('active');
                    startNotificationPolling();
                }, 10);
            } else {
                closeNotification();
            }
        }

        function closeNotification() {
            const overlay = document.getElementById('notificationOverlay');
            if (overlay.classList.contains('active')) {
                overlay.classList.remove('active');
                clearInterval(notificationInterval);
                notificationInterval = null;
                setTimeout(() => {
                    overlay.style.display = 'none';
                }, 500);
            }
        }

        function startNotificationPolling() {
            if (notificationInterval) {
                clearInterval(notificationInterval);
            }
            notificationInterval = setInterval(fetchNotifications, 2000);
            fetchNotifications();
        }

        function extractSubject(message) {
            const lowerMessage = message ? message.toLowerCase() : '';
            const subjects = {
                'withdrawal': 'Withdrawal',
                'transferred': 'Transfer',
                'deposited': 'Deposit',
                'payment': 'Payment',
                'refund': 'Refund',
                'charge': 'Charge',
                'subscribed': 'Subscription',
                'broker credentials': 'Broker Credentials',
                'account': 'Account Update',
                'profile': 'Profile Update',
                'password': 'Password Change',
                'login': 'Login Activity',
                'verification': 'Verification',
                'transaction': 'Transaction'
            };

            for (const [key, value] of Object.entries(subjects)) {
                if (lowerMessage.includes(key)) return value;
            }

            const words = lowerMessage.split(' ').filter(word => word);
            return words.length > 0 ? words[0].charAt(0).toUpperCase() + words[0].slice(1) : 'Notification';
        }

        function fetchNotifications() {
            const overlay = document.getElementById('notificationOverlay');
            if (!overlay.classList.contains('active')) return;

            const xhr = new XMLHttpRequest();
            xhr.open('POST', './notifications_fetch.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            const userId = <?php echo json_encode($_SESSION['user_id'] ?? ''); ?>;
            const subaccountId = <?php echo json_encode(isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : 'null'); ?>;
            const data = 'user_id=' + encodeURIComponent(userId) +
                        '&subaccount_id=' + encodeURIComponent(subaccountId === 'null' ? '' : subaccountId);

            console.log('Sending request to notifications_fetch.php with data:', data);

            xhr.onload = function() {
                console.log('Raw response from notifications_fetch.php:', xhr.responseText);
                if (xhr.status === 200) {
                    if (!xhr.responseText) {
                        console.error('No response received from server');
                        document.getElementById('notificationContentArea').innerHTML = `
                            <div class="alert alert-danger">No response received from server</div>
                        `;
                        return;
                    }
                    try {
                        const response = JSON.parse(xhr.responseText.trim());
                        if (response.success) {
                            response.notifications.forEach(notification => {
                                notification.subject = extractSubject(notification.message);
                            });
                            updateNotifications(response.notifications);
                        } else {
                            console.warn('Server error:', response.error);
                            document.getElementById('notificationContentArea').innerHTML = `
                                <div class="alert alert-danger">${response.error || 'Failed to fetch notifications'}</div>
                            `;
                        }
                    } catch (e) {
                        console.error('JSON parsing error:', e.message, 'Response:', xhr.responseText);
                        document.getElementById('notificationContentArea').innerHTML = `
                            <div class="alert alert-danger">Reload the page to view notifications</div>
                        `;
                    }
                } else {
                    console.error('Request failed with status:', xhr.status, 'Response:', xhr.responseText);
                    document.getElementById('notificationContentArea').innerHTML = `
                        <div class="alert alert-danger">Request failed with status: ${xhr.status}</div>
                    `;
                }
            };

            xhr.onerror = function() {
                console.error('Network error occurred');
                document.getElementById('notificationContentArea').innerHTML = `
                    <div class="alert alert-danger">Network error: Unable to connect to server</div>
                `;
            };

            xhr.send(data);
        }

        function updateNotifications(notifications) {
            const contentArea = document.getElementById('notificationContentArea');
            if (!notifications || notifications.length === 0) {
                contentArea.innerHTML = `
                    <div class="no-notifications">
                        <p>No notifications available</p>
                    </div>
                `;
            } else {
                let html = '';
                notifications.forEach(notification => {
                    html += `
                        <div class="notification-div">
                            <div class="notification-title">${notification.subject}</div>
                            <div class="notification-inner">
                                <div class="notification-icon">
                                    <i class="fa-solid fa-bell"></i>
                                </div>
                                <div class="notification-content">
                                    <div class="notification-message">
                                        <p>${notification.message}</p>
                                    </div>
                                    <div class="notification-timestamp">
                                        <span class="date">${notification.date}</span>
                                        <span class="time">${notification.time}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                contentArea.innerHTML = html;
            }
        }
    </script>
</body>
</html>