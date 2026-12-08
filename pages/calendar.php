<?php
require __DIR__ . '/../includes/db_connect.php';
require_login();
$m = $_GET['m'] ?? date('Y-m');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m)) $m = date('Y-m');
$first = strtotime("$m-01");
$days = (int)date('t', $first);
$offset = (int)date('w', $first);
$prev = date('Y-m', strtotime('-1 month', $first));
$next = date('Y-m', strtotime('+1 month', $first));
$from = "$m-01"; $to = "$m-" . str_pad($days, 2, '0', STR_PAD_LEFT);

$s = $conn->prepare('SELECT task_title, due_date, priority, status FROM tasks WHERE user_id=? AND due_date BETWEEN ? AND ? ORDER BY due_date');
$s->bind_param('iss', $_SESSION['user_id'], $from, $to);
$s->execute();
$byDay = [];
foreach ($s->get_result() as $t) $byDay[(int)substr($t['due_date'], 8, 2)][] = $t;

$page_title = 'Calendar'; $active = 'calendar';
include __DIR__ . '/../includes/header.php';
?>
<div class="row-between">
  <h1>Calendar</h1>
  <div class="cal-nav">
    <a class="btn btn-ghost" href="?m=<?= $prev ?>" aria-label="Previous month">Prev</a>
    <strong><?= date('F Y', $first) ?></strong>
    <a class="btn btn-ghost" href="?m=<?= $next ?>" aria-label="Next month">Next</a>
  </div>
</div>
<section class="card cal-scroll">
  <div class="cal">
    <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d): ?><div class="cal-h"><?= $d ?></div><?php endforeach; ?>
    <?php for ($i = 0; $i < $offset; $i++): ?><div class="cal-d blank"></div><?php endfor; ?>
    <?php for ($d = 1; $d <= $days; $d++):
      $isToday = "$m-" . str_pad($d, 2, '0', STR_PAD_LEFT) === date('Y-m-d'); ?>
      <div class="cal-d <?= $isToday ? 'today' : '' ?>">
        <span class="num"><?= $d ?></span>
        <?php foreach ($byDay[$d] ?? [] as $t): ?>
          <div class="chip p-<?= slug($t['priority']) ?> <?= $t['status'] === 'Completed' ? 'done' : '' ?>" title="<?= e($t['task_title'] . ' (' . $t['status'] . ')') ?>"><?= e($t['task_title']) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endfor; ?>
  </div>
  <p class="muted small">Chip color shows priority: red is High, yellow is Medium, green is Low.</p>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
