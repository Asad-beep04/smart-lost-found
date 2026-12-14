<?php
// api/logout.php — end the session and go back to the home page
require_once __DIR__ . '/../auth.php';

$_SESSION = [];
session_destroy();
header('Location: ../index.php');
exit;
