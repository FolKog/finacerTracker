<?php
require_once './src/auth_functions.php';
logout();
header('Location: /login');
exit;
