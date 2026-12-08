<?php
require __DIR__ . '/includes/db_connect.php';
redirect(BASE_URL . (empty($_SESSION['user_id']) ? 'login.php' : 'dashboard.php'));
