<?php
session_start();
// VULNERABILITY: Session is not fully destroyed with cookie invalidation.
session_unset();
session_destroy();
header('Location: login.php');
exit;
?>
