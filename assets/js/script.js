(function () {
  const $ = (id) => document.getElementById(id);

  // Mobile sidebar
  const menuBtn = $('menuBtn'), sidebar = $('sidebar');
  if (menuBtn) menuBtn.addEventListener('click', () => sidebar.classList.toggle('open'));

  // Task modal (add / edit)
  const modal = $('taskModal');
  if (!modal) return;
  const form = $('taskForm');
  const open = () => { modal.hidden = false; $('f_title').focus(); };
  const close = () => { modal.hidden = true; };

  $('newTask').addEventListener('click', () => {
    form.reset();
    form.action = '../actions/add_task.php';
    $('modalTitle').textContent = 'Add task';
    $('f_due').min = '';
    open();
  });

  document.querySelectorAll('.edit-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const t = JSON.parse(btn.dataset.task);
      form.action = '../actions/edit_task.php';
      $('modalTitle').textContent = 'Edit task';
      $('f_id').value = t.task_id;
      $('f_title').value = t.task_title;
      $('f_desc').value = t.description || '';
      $('f_cat').value = t.category;
      $('f_due').value = t.due_date;
      $('f_pri').value = t.priority;
      $('f_sta').value = t.status;
      open();
    });
  });

  $('cancelModal').addEventListener('click', close);
  modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
})();
