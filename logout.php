<?php
session_start();

// Destroy all session data to log the user out safely
$_SESSION = array();
session_destroy();

header("Location: index.php");
exit();
?>