<?php
require __DIR__ . '/includes/db_connect.php';
$_SESSION = [];
session_destroy();
redirect(BASE_URL . 'login.php');
