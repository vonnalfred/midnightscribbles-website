<?php session_start();
session_destroy();
header("Location: /midnightscribbles/login.php");
exit;
?>