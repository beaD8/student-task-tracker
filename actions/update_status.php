<?php
require __DIR__ . '/../includes/db_connect.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(BASE_URL . 'pages/tasks.php');
csrf_check();
$id = (int)($_POST['task_id'] ?? 0);
$status = $_POST['status'] ?? '';
if (in_array($status, STATUSES)) {
    $s = $conn->prepare('UPDATE tasks SET status=? WHERE task_id=? AND user_id=?');
    $s->bind_param('sii', $status, $id, $_SESSION['user_id']);
    $s->execute();
    flash('Status changed to ' . $status . '.');
}
redirect(BASE_URL . 'pages/tasks.php');
