<?php
// createaccountphp.php
require_once 'usersdb.php';

try {
    $pdo = connectToDatabase();
    error_log("createaccountphp.php: Database connection successful");

    // Define special users for 'unique' rank
    $specialUsers = [
        'email' => [
            'techknowdgeteam@gmail.com',
            'techknowdge12@gmail.com',
            'taiwothrone06@gmail.com',
            'kennyking8128@gmail.com'
        ],
        'username' => [
            'techknowdge',
            'taiwothrone',
            'iamkennyking'
        ]
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Extract and sanitize data
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $firstname = trim($_POST['firstName'] ?? '');
        $lastname = trim($_POST['lastName'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $account_creation_date = gmdate('Y-m-d H:i:s');

        // Server-side validation
        $emailRegex = '/^[\w\.-]+@[\w\.-]+\.\w+$/';
        $usernameRegex = '/^[a-zA-Z0-9_-]{3,20}$/';

        if (!$email || !$password || !$firstname || !$lastname || !$username) {
            $_SESSION['error'] = 'All fields are required';
            error_log("createaccountphp.php: Missing required fields");
            header('Location: createaccount.php');
            exit;
        }

        if (!preg_match($emailRegex, $email)) {
            $_SESSION['error'] = 'Invalid email address';
            error_log("createaccountphp.php: Invalid email format: $email");
            header('Location: createaccount.php');
            exit;
        }

        if (strlen($password) < 8 || !preg_match('/\d/', $password) || !preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            $_SESSION['error'] = 'Password must be at least 8 characters, contain a number, and a special character';
            error_log("createaccountphp.php: Invalid password format");
            header('Location: createaccount.php');
            exit;
        }

        if (!preg_match($usernameRegex, $username)) {
            $_SESSION['error'] = 'Username must be 3-20 characters and contain only letters, numbers, underscores, or hyphens';
            error_log("createaccountphp.php: Invalid username format: $username");
            header('Location: createaccount.php');
            exit;
        }

        // Check for duplicates
        $checkResult = checkDuplicate($pdo, 'email', $email, true);
        if ($checkResult['exists']) {
            $status = $checkResult['status'];
            if ($status === 'suspended') {
                $_SESSION['error'] = 'This email has already been suspended';
                error_log("createaccountphp.php: Suspended email: $email");
                header('Location: appeal.php');
                exit;
            } elseif ($status === 'disabled') {
                $_SESSION['error'] = 'This user has been disabled';
                error_log("createaccountphp.php: Disabled email: $email");
                header('Location: createaccount.php');
                exit;
            } else {
                $_SESSION['error'] = 'Email already exists';
                error_log("createaccountphp.php: Email already exists: $email");
                header('Location: createaccount.php');
                exit;
            }
        }
        if ($checkResult['error']) {
            $_SESSION['error'] = 'Error checking email availability';
            error_log("createaccountphp.php: Email check error: " . $checkResult['error']);
            header('Location: createaccount.php');
            exit;
        }

        $checkResult = checkDuplicate($pdo, 'username', $username);
        if ($checkResult['exists']) {
            $_SESSION['error'] = 'Username already exists';
            error_log("createaccountphp.php: Username already exists: $username");
            header('Location: createaccount.php');
            exit;
        }
        if ($checkResult['error']) {
            $_SESSION['error'] = 'Error checking username availability';
            error_log("createaccountphp.php: Username check error: " . $checkResult['error']);
            header('Location: createaccount.php');
            exit;
        }

        // Determine user rank
        $user_rank = in_array($email, $specialUsers['email']) || in_array($username, $specialUsers['username']) ? 'unique' : 'regular';

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert user into database
        $insertQuery = "
            INSERT INTO users (email, password, firstname, lastname, username, account_creation_date, account_status, user_rank)
            VALUES (:email, :password, :firstname, :lastname, :username, :account_creation_date, 'active', :user_rank)
        ";
        $stmt = $pdo->prepare($insertQuery);
        $stmt->execute([
            ':email' => $email,
            ':password' => $hashed_password,
            ':firstname' => $firstname,
            ':lastname' => $lastname,
            ':username' => $username,
            ':account_creation_date' => $account_creation_date,
            ':user_rank' => $user_rank
        ]);

        // Get the newly created user ID
        $userId = $pdo->lastInsertId();
        $_SESSION['user_id'] = $userId;
        $_SESSION['email'] = $email;
        $_SESSION['username'] = $username;
        $_SESSION['user_rank'] = $user_rank;
        $_SESSION['subaccount_id'] = null;
        $_SESSION['message'] = 'Account created successfully. You can now log in.';
        error_log("createaccountphp.php: Account created for user ID: $userId, email: $email, username: $username, rank: $user_rank, subaccount_id: null");

        header('Location: login.php');
        exit;
    }
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $_SESSION['error'] = 'Email or username already exists';
        error_log("createaccountphp.php: Duplicate entry error: " . $e->getMessage());
    } else {
        $_SESSION['error'] = 'Database error: ' . $e->getMessage();
        error_log("createaccountphp.php: Database error: " . $e->getMessage());
    }
    header('Location: createaccount.php');
    exit;
} catch (Exception $e) {
    $_SESSION['error'] = 'Server error: ' . $e->getMessage();
    error_log("createaccountphp.php: Server error: " . $e->getMessage());
    header('Location: createaccount.php');
    exit;
}
?>