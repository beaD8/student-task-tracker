<?php
require __DIR__ . '/../includes/db_connect.php';
require_login();
$s = $conn->prepare("SELECT task_title, category, due_date, priority, DATEDIFF(due_date, CURDATE()) AS days_left
  FROM tasks WHERE user_id=? AND status <> 'Completed' AND due_date <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
  ORDER BY due_date");
$s->bind_param('i', $_SESSION['user_id']);
$s->execute();
$rows = $s->get_result()->fetch_all(MYSQLI_ASSOC);

$page_title = 'Notifications'; $active = 'notifications';
include __DIR__ . '/../includes/header.php';
?>
<h1>Notifications</h1>
<p class="muted">Tasks that are overdue or due within the next 3 days.</p>
<section class="card">
<?php if (!$rows): ?>
  <p class="empty">You're all caught up. No deadlines in the next 3 days.</p>
<?php else: foreach ($rows as $r):
  $d = (int)$r['days_left'];
  [$label, $cls] = $d < 0 ? ['Overdue by ' . abs($d) . ' day' . (abs($d) > 1 ? 's' : ''), 'high']
                 : ($d === 0 ? ['Due today', 'high'] : ($d === 1 ? ['Due tomorrow', 'medium'] : ["Due in $d days", 'low'])); ?>
  <div class="notice n-<?= $cls ?>">
    <div><strong><?= e($r['task_title']) ?></strong>
      <div class="muted small"><?= e($r['category']) ?> &middot; <?= date('M j, Y', strtotime($r['due_date'])) ?></div></div>
    <div><?= badge($r['priority']) ?> <span class="notice-label"><?= $label ?></span></div>
  </div>
<?php endforeach; endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
