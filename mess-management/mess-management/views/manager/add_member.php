<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';

Middleware::requireManager();

header("Location: members.php?action=add");
exit();
?>
