<?php
require_once __DIR__ . '/../includes/security.php';

startSecureSession();
clearAdminSession();

header('Location: /admin/login.php');
exit;
