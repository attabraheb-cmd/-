<?php
require_once 'auth.php';
logoutAdmin();
header('Location: admin_login.php');
exit;
