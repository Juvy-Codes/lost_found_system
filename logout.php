<?php
session_start();
session_unset(); // Clears all session variables
session_destroy(); // Destroys the session
header("Location: login.php");
exit(); // Important: Stops any further code from running
?>