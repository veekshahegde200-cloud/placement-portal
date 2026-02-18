<?php
session_start();
session_unset();     // Unset all session variables
session_destroy();   // Destroy the session

// Redirect to login page (change as needed)
header("Location: company_login.php");
exit();
?>
