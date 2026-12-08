<?php
require __DIR__ . '/includes/db_connect.php';
require_login();
$uid = $_SESSION['user_id'];

$q = $conn->prepare("SELECT COUNT(*) total,
  SUM(status='Pending') pending, SUM(status='In Progress') progress, SUM(status='Completed') done,
  SUM(status<>'Completed' AND due_date < CURDATE()) overdue
  FROM tasks WHERE user_id = ?");
$q->bind_param('i', $uid);
$q->execute();
$c = array_map('intval', $q->get_result()->fetch_assoc());
$pct = $c['total'] ? round($c['done'] / $c['total'] * 100) : 0;

$u = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? AND status <> 'Completed' AND due_date >= CURDATE()
  ORDER BY due_date, FIELD(priority,'High','Medium','Low') LIMIT 6");
$u->bind_param('i', $uid);
$u->execute();
$upcoming = $u->get_result()->fetch_all(MYSQLI_ASSOC);

$page_title = 'Dashboard'; $active = 'dashboard';
include __DIR__ . '/includes/header.php';
?>
<h1>Hi, <?= e(explode(' ', $_SESSION['full_name'])[0]) ?></h1>
<p class="muted">
  <?php if ($c['overdue']): ?><?= $c['overdue'] ?> overdue task<?= $c['overdue'] > 1 ? 's' : '' ?> need attention.
  <?php elseif ($c['total'] - $c['done']): ?>You're on track. Here's what's coming up.
  <?php else: ?>Nothing pending. Add a task to get started.<?php endif; ?>
</p>

<section class="stats">
  <div class="card stat"><span>Total tasks</span><strong><?= $c['total'] ?></strong></div>
  <div class="card stat"><span>Pending</span><strong><?= $c['pending'] ?></strong></div>
  <div class="card stat"><span>In progress</span><strong class="t-blue"><?= $c['progress'] ?></strong></div>
  <div class="card stat"><span>Completed</span><strong class="t-green"><?= $c['done'] ?></strong></div>
  <div class="card stat"><span>Overdue</span><strong class="t-red"><?= $c['overdue'] ?></strong></div>
</section>

<section class="card">
  <div class="row-between"><h2>Overall progress</h2><strong><?= $pct ?>%</strong></div>
  <div class="bar" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"><i style="width:<?= $pct ?>%"></i></div>
</section>

<section class="card">
  <div class="row-between"><h2>Upcoming deadlines</h2><a class="btn btn-ghost" href="pages/tasks.php">View all tasks</a></div>
  <?php if (!$upcoming): ?>
    <p class="empty">No upcoming deadlines. <a href="pages/tasks.php">Add a task</a> to see it here.</p>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Task</th><th>Category</th><th>Due</th><th>Priority</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($upcoming as $t): ?>
      <tr>
        <td><?= e($t['task_title']) ?></td><td><?= e($t['category']) ?></td>
        <td><?= date('M j, Y', strtotime($t['due_date'])) ?></td>
        <td><?= badge($t['priority']) ?></td><td><?= badge($t['status']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
