<?php
session_start(); // Connect to the current session
session_unset(); // Remove all session variables
session_destroy(); // Destroy the session entirely

// Redirect to login page
header("Location: login.php");
exit();
?>