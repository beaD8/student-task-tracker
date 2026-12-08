<?php
require __DIR__ . '/../includes/db_connect.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(BASE_URL . 'pages/tasks.php');
csrf_check();
[$d, $err] = task_input();
if ($err) { flash($err, 'error'); redirect(BASE_URL . 'pages/tasks.php'); }
$s = $conn->prepare('INSERT INTO tasks (user_id, task_title, description, category, due_date, priority, status) VALUES (?,?,?,?,?,?,?)');
$s->bind_param('issssss', $_SESSION['user_id'], $d['title'], $d['description'], $d['category'], $d['due_date'], $d['priority'], $d['status']);
$s->execute();
flash('Task added.');
redirect(BASE_URL . 'pages/tasks.php');
