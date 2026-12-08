<?php
require __DIR__ . '/../includes/db_connect.php';
require_login();
$uid = $_SESSION['user_id'];

$fs = $_GET['status'] ?? ''; $fp = $_GET['priority'] ?? ''; $fq = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM tasks WHERE user_id = ?'; $types = 'i'; $args = [$uid];
if (in_array($fs, STATUSES))   { $sql .= ' AND status = ?';   $types .= 's'; $args[] = $fs; }
if (in_array($fp, PRIORITIES)) { $sql .= ' AND priority = ?'; $types .= 's'; $args[] = $fp; }
if ($fq !== '')                { $sql .= ' AND task_title LIKE ?'; $types .= 's'; $args[] = '%' . $fq . '%'; }
$sql .= " ORDER BY status = 'Completed', due_date";
$st = $conn->prepare($sql);
$st->bind_param($types, ...$args);
$st->execute();
$tasks = $st->get_result()->fetch_all(MYSQLI_ASSOC);
$today = date('Y-m-d');

$page_title = 'My Tasks'; $active = 'tasks';
include __DIR__ . '/../includes/header.php';
?>
<div class="row-between">
  <h1>My Tasks</h1>
  <button class="btn" id="newTask">Add task</button>
</div>

<form class="filters card" method="get">
  <input type="search" name="q" placeholder="Search by title" value="<?= e($fq) ?>">
  <select name="status"><option value="">All statuses</option>
    <?php foreach (STATUSES as $s): ?><option <?= $fs === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
  <select name="priority"><option value="">All priorities</option>
    <?php foreach (PRIORITIES as $p): ?><option <?= $fp === $p ? 'selected' : '' ?>><?= $p ?></option><?php endforeach; ?></select>
  <button class="btn btn-ghost" type="submit">Filter</button>
</form>

<section class="card">
<?php if (!$tasks): ?>
  <p class="empty">No tasks found. Select "Add task" to create your first one.</p>
<?php else: ?>
<div class="table-wrap"><table>
  <thead><tr><th>Task</th><th>Category</th><th>Due</th><th>Priority</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($tasks as $t):
    $late = $t['status'] !== 'Completed' && $t['due_date'] < $today; ?>
    <tr class="<?= $t['status'] === 'Completed' ? 'done' : '' ?>">
      <td><strong><?= e($t['task_title']) ?></strong>
        <?php if ($t['description']): ?><div class="muted small"><?= e($t['description']) ?></div><?php endif; ?></td>
      <td><?= e($t['category']) ?></td>
      <td class="<?= $late ? 't-red' : '' ?>"><?= date('M j, Y', strtotime($t['due_date'])) ?><?= $late ? '<div class="small">Overdue</div>' : '' ?></td>
      <td><?= badge($t['priority']) ?></td>
      <td>
        <form method="post" action="../actions/update_status.php">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">
          <select name="status" class="status-select s-<?= slug($t['status']) ?>" onchange="this.form.submit()" aria-label="Change status">
            <?php foreach (STATUSES as $s): ?><option <?= $t['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
          </select>
        </form>
      </td>
      <td class="actions">
        <button class="btn btn-ghost edit-btn" data-task='<?= e(json_encode($t)) ?>'>Edit</button>
        <form method="post" action="../actions/delete_task.php" onsubmit="return confirm('Delete this task? This cannot be undone.')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">
          <button class="btn btn-danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
</section>

<div class="modal" id="taskModal" hidden>
  <form class="modal-box" method="post" id="taskForm" action="../actions/add_task.php">
    <h2 id="modalTitle">Add task</h2>
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="task_id" id="f_id">
    <label>Title <input name="task_title" id="f_title" maxlength="150" required></label>
    <label>Description <textarea name="description" id="f_desc" rows="3"></textarea></label>
    <div class="grid2">
      <label>Category <select name="category" id="f_cat"><?php foreach (CATEGORIES as $x): ?><option><?= $x ?></option><?php endforeach; ?></select></label>
      <label>Due date <input type="date" name="due_date" id="f_due" required></label>
      <label>Priority <select name="priority" id="f_pri"><?php foreach (PRIORITIES as $x): ?><option <?= $x === 'Medium' ? 'selected' : '' ?>><?= $x ?></option><?php endforeach; ?></select></label>
      <label>Status <select name="status" id="f_sta"><?php foreach (STATUSES as $x): ?><option><?= $x ?></option><?php endforeach; ?></select></label>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn btn-ghost" id="cancelModal">Cancel</button>
      <button type="submit" class="btn">Save task</button>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
