<?php
// errorlog.php
require_once 'cipherdb.php'; // Include database credentials (host, dbname, username, password)

// Start session to access existing errors
session_start();

// Initialize errors array
$errors = [];
error_log("errorlog.php: Starting database and session error checks");

// Step 1: Connect to the database
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    error_log("errorlog.php: Connected to database $dbname");
} catch (PDOException $e) {
    $errors[] = "Connection to server failed: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    error_log("errorlog.php: Database connection failed - " . $e->getMessage());
}

// Step 2: Define expected tables and their columns (based on setup_database.php)
$tables = [
    'users' => [
        'columns' => [
            'id' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
            'email' => 'VARCHAR(255) NOT NULL UNIQUE',
            'password' => 'VARCHAR(255) NOT NULL',
            'firstname' => 'VARCHAR(100) NOT NULL',
            'lastname' => 'VARCHAR(100) NOT NULL',
            'username' => 'VARCHAR(50) NOT NULL UNIQUE',
            'country' => 'VARCHAR(50) NOT NULL',
            'phonenumber' => 'VARCHAR(20) NOT NULL',
            'account_creation_date' => 'DATETIME NOT NULL',
            'account_status' => "ENUM('active', 'suspended', 'disabled') DEFAULT 'active'",
            'user_rank' => "ENUM('unique', 'regular') DEFAULT 'regular'",
            'theme_mode' => "ENUM('dark', 'white') DEFAULT 'dark'"
        ],
        'foreign_keys' => []
    ],
    'loginhistory' => [
        'columns' => [
            'id' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
            'userid' => 'INT UNSIGNED NOT NULL',
            'current_login_timestamp' => 'DATETIME NOT NULL',
            'recent_login_timestamp' => 'DATETIME',
            'ip_address' => 'VARCHAR(45) NOT NULL',
            'device_information' => 'TEXT'
        ],
        'foreign_keys' => [
            'userid' => ['referenced_table' => 'users', 'referenced_column' => 'id', 'constraint_name' => 'loginhistory_ibfk_1']
        ]
    ],
    'subaccounts' => [
        'columns' => [
            'subaccount_id' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
            'user_id' => 'INT UNSIGNED NOT NULL',
            'username' => 'VARCHAR(50) NOT NULL UNIQUE',
            'account_name' => 'VARCHAR(200) NOT NULL',
            'password' => 'VARCHAR(255) NOT NULL',
            'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'account_status' => "ENUM('active', 'suspended', 'disabled') DEFAULT 'active'",
            'require_password' => "ENUM('yes', 'no') DEFAULT 'no'"
        ],
        'foreign_keys' => [
            'user_id' => ['referenced_table' => 'users', 'referenced_column' => 'id', 'constraint_name' => 'subaccounts_ibfk_1']
        ]
    ],
    'user_programmes' => [
        'columns' => [
            'id' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
            'user_id' => 'INT UNSIGNED NOT NULL',
            'subaccount_id' => 'INT UNSIGNED DEFAULT NULL',
            'programme' => 'VARCHAR(100) NOT NULL',
            'status' => "VARCHAR(100) DEFAULT 'No interest'",
            'broker_server' => "VARCHAR(100) DEFAULT 'none'",
            'broker_loginid' => "VARCHAR(100) DEFAULT 'none'",
            'broker_password' => "VARCHAR(100) DEFAULT 'none'",
            'broker_status' => "VARCHAR(100) DEFAULT 'none'",
            'broker' => "VARCHAR(100) DEFAULT 'none'",
            'category' => "VARCHAR(100) DEFAULT 'none'",
            'leverage' => "VARCHAR(50) DEFAULT 'low'",
            'initial_balance' => 'DECIMAL(15,2) DEFAULT 0.00',
            'current_balance' => 'DECIMAL(15,2) DEFAULT 0.00',
            'profit_and_loss' => 'DECIMAL(15,2) DEFAULT 0.00',
            'profit_split' => 'VARCHAR(50) DEFAULT NULL',
            'programme_trades_analytics' => "TEXT DEFAULT 'none'",
            'programme_roichart_analytics' => "TEXT DEFAULT 'none'",
            'programme_daily_roi_report' => "TEXT DEFAULT 'none'",
            'programme_daily_trades_report' => "TEXT DEFAULT 'none'",
            'loyalty_status' => "ENUM('active', 'inactive', 'pending', 'none') DEFAULT 'none'",
            'loyalty_status_timerange' => "VARCHAR(100) DEFAULT 'none'",
            'last_status' => "VARCHAR(100) DEFAULT 'none'",
            'last_violation' => "VARCHAR(100) DEFAULT 'none'",
            'last_programme_violated' => "VARCHAR(255) DEFAULT 'none'",
            'account_username' => "VARCHAR(50) DEFAULT 'none'",
            'account_type' => "ENUM('main_account', 'subaccount', 'none') DEFAULT 'none'",
            'broker_account_username' => "VARCHAR(50) DEFAULT 'none'",
            'broker_account_type' => "ENUM('main_account', 'subaccount', 'none') DEFAULT 'none'",
            'returns_method' => "ENUM('linear_returns', 'compounding') DEFAULT 'linear_returns'",
            'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ],
        'foreign_keys' => [
            'user_id' => ['referenced_table' => 'users', 'referenced_column' => 'id', 'constraint_name' => 'user_programmes_ibfk_1'],
            'subaccount_id' => ['referenced_table' => 'subaccounts', 'referenced_column' => 'subaccount_id', 'constraint_name' => 'user_programmes_ibfk_2']
        ],
        'unique_keys' => [
            'unique_user_programme' => ['columns' => ['user_id', 'subaccount_id', 'programme']]
        ]
    ],
    'notifications' => [
        'columns' => [
            'id' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
            'user_id' => 'INT UNSIGNED NOT NULL',
            'subaccount_id' => 'INT UNSIGNED DEFAULT NULL',
            'notification_messages' => 'TEXT NOT NULL',
            'time_stamp' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ],
        'foreign_keys' => [
            'user_id' => ['referenced_table' => 'users', 'referenced_column' => 'id', 'constraint_name' => 'notifications_ibfk_1'],
            'subaccount_id' => ['referenced_table' => 'subaccounts', 'referenced_column' => 'subaccount_id', 'constraint_name' => 'notifications_ibfk_2']
        ]
    ],
    'user_activities' => [
        'columns' => [
            'id' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
            'user_id' => 'INT UNSIGNED NOT NULL',
            'subaccount_id' => 'INT UNSIGNED DEFAULT NULL',
            'activity_message' => 'TEXT NOT NULL',
            'time_stamp' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'transaction_holder_name' => 'VARCHAR(255) DEFAULT NULL',
            'transaction_amount' => 'VARCHAR(50) DEFAULT NULL',
            'transaction_type' => 'VARCHAR(50) DEFAULT NULL',
            'transaction_id' => 'VARCHAR(100) DEFAULT NULL',
            'transaction_status' => 'VARCHAR(50) DEFAULT NULL',
            'transaction_to' => 'VARCHAR(255) DEFAULT NULL',
            'transaction_authority' => 'VARCHAR(255) DEFAULT NULL'
        ],
        'foreign_keys' => [
            'user_id' => ['referenced_table' => 'users', 'referenced_column' => 'id', 'constraint_name' => 'user_activities_ibfk_1'],
            'subaccount_id' => ['referenced_table' => 'subaccounts', 'referenced_column' => 'subaccount_id', 'constraint_name' => 'user_activities_ibfk_2']
        ]
    ],
    'errorlog' => [
        'columns' => [
            'id' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
            'errorlogs' => 'TEXT NOT NULL',
            'time_stamp' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        ],
        'foreign_keys' => []
    ]
];

// Step 3: Check table existence, columns, and foreign keys
if (empty($errors)) {
    foreach ($tables as $table => $config) {
        try {
            // Check if table exists
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() === 0) {
                $errors[] = "Connection to server failed, $table table doesn't exist";
                error_log("errorlog.php: Table $table does not exist");
                continue;
            }
            error_log("errorlog.php: Table $table exists");

            // Check columns
            $stmt = $pdo->query("SHOW COLUMNS FROM $table");
            $existing_columns = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $existing_columns[] = $row['Field'];
            }
            foreach ($config['columns'] as $column => $type) {
                if (!in_array($column, $existing_columns)) {
                    $errors[] = "Server failed, $column doesn't exist in $table table";
                    error_log("errorlog.php: Column $column missing in $table table");
                } else {
                    error_log("errorlog.php: Column $column exists in $table table");
                }
            }

            // Check foreign keys
            foreach ($config['foreign_keys'] as $column => $fk) {
                $stmt = $pdo->query("
                    SELECT CONSTRAINT_NAME 
                    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                    WHERE TABLE_NAME = '$table' 
                    AND COLUMN_NAME = '$column' 
                    AND REFERENCED_TABLE_NAME = '{$fk['referenced_table']}' 
                    AND REFERENCED_COLUMN_NAME = '{$fk['referenced_column']}'
                ");
                if ($stmt->rowCount() === 0) {
                    $errors[] = "Server failed, foreign key {$fk['constraint_name']} doesn't exist in $table table";
                    error_log("errorlog.php: Foreign key {$fk['constraint_name']} missing in $table table");
                } else {
                    error_log("errorlog.php: Foreign key {$fk['constraint_name']} exists in $table table");
                }
            }

            // Check unique keys (for user_programmes)
            if (isset($config['unique_keys'])) {
                foreach ($config['unique_keys'] as $key_name => $key_config) {
                    $stmt = $pdo->query("
                        SELECT CONSTRAINT_NAME 
                        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                        WHERE TABLE_NAME = '$table' 
                        AND CONSTRAINT_NAME = '$key_name'
                    ");
                    if ($stmt->rowCount() === 0) {
                        $errors[] = "Server failed, unique key $key_name doesn't exist in $table table";
                        error_log("errorlog.php: Unique key $key_name missing in $table table");
                    } else {
                        error_log("errorlog.php: Unique key $key_name exists in $table table");
                    }
                }
            }
        } catch (PDOException $e) {
            $errors[] = "Error checking $table table: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            error_log("errorlog.php: Error checking $table table - " . $e->getMessage());
        }
    }
}

// Step 4: Check existing session error
$session_error = isset($_SESSION['error']) ? htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') : '';
if ($session_error) {
    $errors[] = $session_error;
    error_log("errorlog.php: Session error detected - $session_error");
    unset($_SESSION['error']);
} else {
    error_log("errorlog.php: No session errors detected");
}

// Step 5: Log errors to errorlog table
if (isset($pdo)) {
    try {
        if (!empty($errors)) {
            foreach ($errors as $error) {
                $stmt = $pdo->prepare("INSERT INTO errorlog (errorlogs, time_stamp) VALUES (:errorlogs, NOW())");
                $stmt->execute(['errorlogs' => $error]);
                error_log("errorlog.php: Inserted error into errorlog table - $error");
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO errorlog (errorlogs, time_stamp) VALUES (:errorlogs, NOW())");
            $stmt->execute(['errorlogs' => 'No errors detected']);
            error_log("errorlog.php: Inserted 'No errors detected' into errorlog table");
        }
    } catch (PDOException $e) {
        error_log("errorlog.php: Failed to insert into errorlog table - " . $e->getMessage());
    }
}

// Step 6: Handle output based on request type
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    // AJAX request: return JSON response and exit
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'errors' => $errors]);
    exit;
} else {
    // Direct access: display errors (no redirect)
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error Log</title>
        <style>
            body {
                font-family: 'Roboto Mono', monospace;
                background: #0a0a0a;
                color: #00ccff;
                margin: 0;
                padding: 20px;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                overflow: hidden;
            }
            .error-container {
                max-width: 600px;
                text-align: center;
            }
            .error-container h1 {
                font-size: 24px;
                margin-bottom: 20px;
            }
            .error-container ul {
                list-style: none;
                padding: 0;
            }
            .error-container li {
                margin: 10px 0;
                padding: 10px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 5px;
            }
            .error-container a {
                color: #00ccff;
                text-decoration: none;
            }
            .error-container a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div style="display: none;">
                <?php if (!empty($errors)): ?>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                <?php endif; ?>
            </div>
            <p><a href="login.php">Return to Login</a></p>
        </div>
    </body>
    </html>
    <?php
}
?>