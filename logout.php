<?php
session_start();

// Destroy the session
session_unset();
session_destroy();

// Expire the cookie
setcookie("user", "", time() + 60, '/');

// Redirect to login page
header("Location: login.php");
exit();
?>
