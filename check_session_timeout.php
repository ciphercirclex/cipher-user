<?php
// check_session_timeout.php
require_once 'session.php';

// Call checkSessionTimeout from session.php
// If the session is timed out, checkSessionTimeout will redirect to errorlog.php and exit
checkSessionTimeout();

// If we reach here, the session has not timed out
header('Content-Type: application/json');
echo json_encode(['timeout' => false]);
?>