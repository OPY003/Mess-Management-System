<?php
require_once 'config/db.php';
require_once 'config/auth.php';
require_once 'config/middleware.php';

Middleware::requireLogin();

Auth::logout();
header("Location: index.php");
exit();
?>
