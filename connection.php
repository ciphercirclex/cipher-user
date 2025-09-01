<?php
// test_session_db.php
error_log("test_session_db.php: Starting test");
require_once 'usersdb.php';
error_log("test_session_db.php: cipherdb.php included - Host: " . (isset($host) ? $host : 'unset') . 
          ", DB: " . (isset($dbname) ? $dbname : 'unset') . 
          ", User: " . (isset($username) ? $username : 'unset') . 
          ", Password: " . (isset($password) ? '[set]' : '[empty]'));
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;port=3306", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connection successful!";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>