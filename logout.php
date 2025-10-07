<?php
session_start();
$users = [];
session_destroy();
header('Location: login.php');
exit();
?>