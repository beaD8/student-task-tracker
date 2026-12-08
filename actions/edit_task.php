<?php
require __DIR__ . '/../includes/db_connect.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(BASE_URL . 'pages/tasks.php');
csrf_check();
$id = (int)($_POST['task_id'] ?? 0);
[$d, $err] = task_input();
if ($err) { flash($err, 'error'); redirect(BASE_URL . 'pages/tasks.php'); }
$s = $conn->prepare('UPDATE tasks SET task_title=?, description=?, category=?, due_date=?, priority=?, status=? WHERE task_id=? AND user_id=?');
$s->bind_param('ssssssii', $d['title'], $d['description'], $d['category'], $d['due_date'], $d['priority'], $d['status'], $id, $_SESSION['user_id']);
$s->execute();
flash('Task updated.');
redirect(BASE_URL . 'pages/tasks.php');
