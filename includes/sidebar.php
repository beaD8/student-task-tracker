<?php
$nav = [
  'dashboard' => ['Dashboard', 'dashboard.php', 'dashboard'],
  'tasks' => ['My Tasks', 'pages/tasks.php', 'tasks'],
  'calendar' => ['Calendar', 'pages/calendar.php', 'calendar'],
  'notifications' => ['Notifications', 'pages/notifications.php', 'bell'],
  'profile' => ['Profile', 'pages/profile.php', 'user'],
];
?>
<button class="menu-btn" id="menuBtn" aria-label="Open menu"><?= icon('menu') ?></button>
<aside class="sidebar" id="sidebar">
  <div class="brand">StudyTrack</div>
  <nav>
    <?php foreach ($nav as $key => [$label, $href, $ic]): ?>
      <a href="<?= BASE_URL . $href ?>" class="<?= ($active ?? '') === $key ? 'active' : '' ?>"><?= icon($ic) ?><?= $label ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="side-foot">
    <span><?= e($_SESSION['full_name']) ?></span>
    <a href="<?= BASE_URL ?>logout.php"><?= icon('logout') ?>Log out</a>
  </div>
</aside>
