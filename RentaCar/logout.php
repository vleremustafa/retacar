<?php
session_start();
session_unset();  // Unset all session variables
session_destroy();  // Destroy the session

header("Location: index.php");  // Redirect to home page or wherever you want
exit();
?>
