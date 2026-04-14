<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['rolle'] = 'admin';
header("Location: /aufgabe_a/pages/admin.php");
exit;
?>