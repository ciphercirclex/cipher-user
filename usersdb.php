<?php
// usersdb.php
session_start();

// Database connection parameters
include 'cipherdb.php';


// Function to connect to the database
if (!function_exists('connectToDatabase')) {
    function connectToDatabase() {
        global $host, $dbname, $dbUsername, $dbPassword;
        error_log("usersdb.php: Connecting to DB - Host: " . ($host ?? 'unset') . 
                  ", DB: " . ($dbname ?? 'unset') . 
                  ", User: " . ($dbUsername ?? 'unset') . 
                  ", Password: " . ($dbPassword ? '[set]' : '[empty]'));
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;port=3306", $dbUsername, $dbPassword);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            error_log("usersdb.php: Database connection successful");
            return $pdo;
        } catch (PDOException $e) {
            error_log("usersdb.php: Database connection error: " . $e->getMessage());
            throw new PDOException("Server error: Database connection failed: " . $e->getMessage());
        }
    }
}

// Function to verify user credentials
function verifyUser($pdo, $identifier, $password, $isEmail) {
    try {
        $query = "SELECT id, email, password, username, account_status FROM users WHERE " . ($isEmail ? "email" : "username") . " = :identifier";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':identifier' => $identifier]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            error_log("usersdb.php: User not found for identifier: $identifier");
            return ['success' => false, 'message' => $isEmail ? 'Incorrect email' : 'Incorrect username'];
        }

        if ($user['account_status'] === 'suspended') {
            error_log("usersdb.php: Account suspended for user: $identifier");
            return ['success' => false, 'message' => 'This account has been suspended'];
        } elseif ($user['account_status'] === 'disabled') {
            error_log("usersdb.php: Account disabled for user: $identifier");
            return ['success' => false, 'message' => 'This account has been disabled'];
        }

        if (!password_verify($password, $user['password'])) {
            error_log("usersdb.php: Incorrect password for user: $identifier");
            return ['success' => false, 'message' => 'Incorrect password'];
        }

        return ['success' => true, 'user' => $user];
    } catch (PDOException $e) {
        error_log("usersdb.php: User verification error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Server error.'];
    }
}

// Function to check for duplicate email or username
function checkDuplicate($pdo, $field, $value, $checkStatus = false) {
    try {
        if ($checkStatus && $field === 'email') {
            $query = "SELECT account_status FROM users WHERE email = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$value]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result) {
                return ['exists' => true, 'status' => $result['account_status']];
            }
            return ['exists' => false];
        } else {
            $query = "SELECT COUNT(*) FROM users WHERE $field = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$value]);
            $count = $stmt->fetchColumn();
            return ['exists' => $count > 0];
        }
    } catch (PDOException $e) {
        error_log("usersdb.php: Duplicate check error: " . $e->getMessage());
        return ['exists' => false, 'error' => 'Server error.'];
    }
}

// Function to parse user agent for device information
function parseUserAgent($user_agent, $timezone) {
    $browser = 'Unknown';
    $os = 'Unknown';
    $device = 'Unknown';
    $brand = 'Unknown';

    // Detect browser
    if (stripos($user_agent, 'Chrome') !== false) {
        $browser = 'Chrome';
    } elseif (stripos($user_agent, 'Firefox') !== false) {
        $browser = 'Firefox';
    } elseif (stripos($user_agent, 'Safari') !== false && stripos($user_agent, 'Chrome') === false) {
        $browser = 'Safari';
    } elseif (stripos($user_agent, 'Edge') !== false || stripos($user_agent, 'Edg/') !== false) {
        $browser = 'Edge';
    } elseif (stripos($user_agent, 'Opera') !== false || stripos($user_agent, 'OPR/') !== false) {
        $browser = 'Opera';
    } elseif (stripos($user_agent, 'MSIE') !== false || stripos($user_agent, 'Trident/') !== false) {
        $browser = 'Internet Explorer';
    }

    // Detect operating system and device
    if (stripos($user_agent, 'Windows') !== false) {
        $os = 'Windows';
        $device = 'PC';
    } elseif (stripos($user_agent, 'Mac OS X') !== false) {
        $os = 'macOS';
        $device = 'Mac';
    } elseif (stripos($user_agent, 'iPhone') !== false) {
        $os = 'iOS';
        $device = 'iPhone';
        preg_match('/iPhone; CPU iPhone OS ([0-9_]+)/', $user_agent, $matches);
        $brand = $matches[1] ? "iPhone (OS {$matches[1]})" : 'iPhone';
    } elseif (stripos($user_agent, 'iPad') !== false) {
        $os = 'iOS';
        $device = 'iPad';
        preg_match('/iPad; CPU OS ([0-9_]+)/', $user_agent, $matches);
        $brand = $matches[1] ? "iPad (OS {$matches[1]})" : 'iPad';
    } elseif (stripos($user_agent, 'Android') !== false) {
        $os = 'Android';
        $device = 'Android Device';
        preg_match('/Android ([0-9.]+)[^;]*; ([^)]+)/', $user_agent, $matches);
        $brand = $matches[2] ? $matches[2] : 'Unknown Android Device';
    } elseif (stripos($user_agent, 'Linux') !== false) {
        $os = 'Linux';
        $device = 'PC';
    }

    // Format timezone
    $timezoneParts = explode('/', $timezone);
    $formattedTimezone = $timezone;
    if (count($timezoneParts) >= 2) {
        $continent = $timezoneParts[0];
        $city = end($timezoneParts);
        $country = count($timezoneParts) > 2 ? $timezoneParts[1] : $city;
        $formattedTimezone = "$continent/$country/$city";
    }

    return "Browser: $browser, OS: $os, Device: $device, Brand: $brand, Timezone: $formattedTimezone";
}
?>