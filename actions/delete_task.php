<?php
require __DIR__ . '/../includes/db_connect.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(BASE_URL . 'pages/tasks.php');
csrf_check();
$id = (int)($_POST['task_id'] ?? 0);
$s = $conn->prepare('DELETE FROM tasks WHERE task_id=? AND user_id=?');
$s->bind_param('ii', $id, $_SESSION['user_id']);
$s->execute();
flash('Task deleted.');
redirect(BASE_URL . 'pages/tasks.php');
